@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    // Daftar menu per role (hanya untuk tampilan; hak akses tetap dijaga middleware di routes)
    $menu = [];
    if (in_array($user->role, ['admin', 'petugas'])) {
        $menu[] = ['route' => 'peminjaman.index',  'icon' => 'bi-journal-text',      'tone' => '',           'judul' => 'Cari Peminjaman',  'ket' => 'Telusuri transaksi berdasarkan ID, nama, status, atau tanggal.'];
        $menu[] = ['route' => 'peminjaman.create', 'icon' => 'bi-journal-plus',      'tone' => 'is-accent',  'judul' => 'Peminjaman Baru',  'ket' => 'Catat peminjaman hingga 3 eksemplar untuk satu anggota.'];
        $menu[] = ['route' => 'laporan.index',     'icon' => 'bi-bar-chart-line',    'tone' => 'is-success', 'judul' => 'Laporan',          'ket' => 'Grafik peminjaman per bulan dan buku terpopuler.'];
        $menu[] = ['route' => 'cek-uji.index',     'icon' => 'bi-clipboard2-check',  'tone' => '',           'judul' => 'Cek Hasil Uji',    'ket' => 'Periksa konsistensi data setelah stress test.'];
    }
    if ($user->role === 'admin') {
        $menu[] = ['route' => 'buku.index',        'icon' => 'bi-book',              'tone' => 'is-accent',  'judul' => 'Kelola Buku',      'ket' => 'Tambah, ubah, dan hapus data koleksi buku.'];
        $menu[] = ['route' => 'pengguna.index',    'icon' => 'bi-people',            'tone' => 'is-success', 'judul' => 'Kelola Pengguna',  'ket' => 'Atur data anggota, status akun, dan denda.'];
    }
    if ($user->role === 'anggota') {
        $menu[] = ['route' => 'anggota.katalog',   'icon' => 'bi-search',            'tone' => '',           'judul' => 'Katalog Buku',     'ket' => 'Cari buku dan cek ketersediaan eksemplar.'];
        $menu[] = ['route' => 'anggota.riwayat',   'icon' => 'bi-clock-history',     'tone' => 'is-accent',  'judul' => 'Riwayat Pinjam',   'ket' => 'Semua peminjaman Anda, beserta statusnya.'];
        $menu[] = ['route' => 'anggota.profil',    'icon' => 'bi-person-circle',     'tone' => 'is-success', 'judul' => 'Profil & Denda',   'ket' => 'Data keanggotaan, batas pinjam, dan denda.'];
    }
@endphp

<div class="welcome-card">
    <span class="role-pill"><i class="bi bi-person-badge me-1"></i>{{ $user->role }}</span>
    <h1>Selamat datang, {{ $user->name }}</h1>
    <p>
        @if ($user->role === 'anggota')
            Pantau buku yang sedang Anda pinjam, jatuh temponya, dan cari koleksi lain di katalog.
        @else
            Pilih menu di bawah untuk mulai bekerja. Menu yang tampil menyesuaikan hak akses akun Anda.
        @endif
    </p>
</div>

{{-- ================= RINGKASAN ANGGOTA ================= --}}
@if ($user->role === 'anggota')
    @if (! isset($pengguna))
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>Akun ini belum terhubung dengan data anggota. Hubungi petugas perpustakaan.</div>
        </div>
    @else
        @php
            $sisa = max(0, $pengguna->batas_maximal - $ringkasan['buku_dipinjam']);
        @endphp

        @if ($pengguna->status_akun !== 'Aktif')
            <div class="alert alert-danger">
                <i class="bi bi-slash-circle"></i>
                <div>Status akun Anda <strong>{{ $pengguna->status_akun }}</strong>. Anda belum bisa meminjam buku, silakan hubungi petugas.</div>
            </div>
        @elseif ($ringkasan['terlambat'] > 0)
            <div class="alert alert-danger">
                <i class="bi bi-alarm"></i>
                <div>Ada <strong>{{ $ringkasan['terlambat'] }} peminjaman</strong> yang sudah lewat jatuh tempo. Segera kembalikan untuk menghindari denda bertambah.</div>
            </div>
        @endif

        <div class="row g-3 gap-section">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card">
                    <span class="stat-icon"><i class="bi bi-book"></i></span>
                    <div>
                        <div class="stat-label">Buku sedang dipinjam</div>
                        <div class="stat-value">{{ $ringkasan['buku_dipinjam'] }} <small class="stat-of">/ {{ $pengguna->batas_maximal }}</small></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card">
                    <span class="stat-icon is-success"><i class="bi bi-plus-circle"></i></span>
                    <div>
                        <div class="stat-label">Sisa kuota pinjam</div>
                        <div class="stat-value">{{ $sisa }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card">
                    <span class="stat-icon {{ $ringkasan['terlambat'] ? 'is-danger' : 'is-accent' }}"><i class="bi bi-alarm"></i></span>
                    <div>
                        <div class="stat-label">Terlambat</div>
                        <div class="stat-value">{{ $ringkasan['terlambat'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card">
                    <span class="stat-icon {{ $pengguna->denda > 0 ? 'is-danger' : 'is-success' }}"><i class="bi bi-cash-coin"></i></span>
                    <div class="min-w-0">
                        <div class="stat-label">Denda</div>
                        <div class="stat-value text-money">Rp{{ number_format($pengguna->denda, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card gap-section">
            <div class="card-header-lite">
                <h2><i class="bi bi-journal-bookmark me-1"></i> Sedang dipinjam</h2>
                <a href="{{ route('anggota.riwayat') }}" class="btn btn-sm btn-soft-primary">Lihat semua riwayat <i class="bi bi-chevron-right"></i></a>
            </div>
            @include('anggota.partials.daftar-pinjam', ['daftar' => $ringkasan['aktif'], 'kosong' => 'Tidak ada buku yang sedang Anda pinjam.'])
        </div>
    @endif
@endif

<h2 class="section-title">Menu cepat</h2>
<div class="row g-3">
    @foreach ($menu as $m)
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route($m['route']) }}" class="menu-card">
                <span class="stat-icon {{ $m['tone'] }}"><i class="bi {{ $m['icon'] }}"></i></span>
                <div>
                    <h3>{{ $m['judul'] }}</h3>
                    <p>{{ $m['ket'] }}</p>
                </div>
                <span class="menu-arrow">Buka <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
    @endforeach
</div>
@endsection
