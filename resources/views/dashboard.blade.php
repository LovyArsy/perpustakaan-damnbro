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
@endphp

<div class="welcome-card">
    <span class="role-pill"><i class="bi bi-person-badge me-1"></i>{{ $user->role }}</span>
    <h1>Selamat datang, {{ $user->name }}</h1>
    <p>Pilih menu di bawah untuk mulai bekerja. Menu yang tampil menyesuaikan hak akses akun Anda.</p>
</div>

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

    @if ($user->role === 'anggota')
        <div class="col-sm-6 col-xl-4">
            <div class="menu-card is-disabled">
                <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
                <div>
                    <h3>Katalog &amp; Riwayat Pinjam</h3>
                    <p>Fitur katalog buku dan riwayat pinjam saya sedang disiapkan.</p>
                </div>
                <span class="menu-arrow text-muted">Segera hadir</span>
            </div>
        </div>
    @endif
</div>
@endsection
