@extends('layouts.app')
@section('title', 'Profil & Denda')
@section('content')
@php
    $statusClass = match ($pengguna->status_akun) {
        'Aktif'    => 'status-success',
        'Diblokir' => 'status-danger',
        default    => 'status-neutral',
    };
    $dipinjam = $ringkasan['buku_dipinjam'];
    $batas = max(1, $pengguna->batas_maximal);
    $persen = min(100, round($dipinjam / $batas * 100));
@endphp

<div class="page-header">
    <div>
        <h1>Profil &amp; Denda</h1>
        <p class="page-subtitle">Data keanggotaan Anda. Untuk mengubah data, hubungi petugas perpustakaan.</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="profile-head">
                    <span class="avatar avatar-lg">{{ mb_substr($pengguna->nama_lengkap, 0, 1) }}</span>
                    <div class="min-w-0">
                        <h2 class="profile-name">{{ $pengguna->nama_lengkap }}</h2>
                        <span class="cell-id">{{ $pengguna->id_pengguna }}</span>
                        <span class="status {{ $statusClass }} ms-2">{{ $pengguna->status_akun }}</span>
                    </div>
                </div>

                <dl class="info-list">
                    <div>
                        <dt>Jenis anggota</dt>
                        <dd>{{ $pengguna->jenis_pengguna }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $pengguna->email }}</dd>
                    </div>
                    <div>
                        <dt>No. Telepon</dt>
                        <dd>{{ $pengguna->no_telepon ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal lahir</dt>
                        <dd>{{ $pengguna->tanggal_lahir?->format('d-m-Y') ?? '—' }}</dd>
                    </div>
                    <div class="info-wide">
                        <dt>Alamat</dt>
                        <dd>{{ $pengguna->alamat_lengkap ?: '—' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-3">
        <div class="card">
            <div class="card-body">
                <div class="stat-label">Kuota pinjam</div>
                <div class="stat-value mb-2">{{ $dipinjam }} <small class="stat-of">/ {{ $pengguna->batas_maximal }} buku</small></div>
                <progress class="quota {{ $persen >= 100 ? 'is-full' : '' }}" value="{{ $dipinjam }}" max="{{ $batas }}">{{ $persen }}%</progress>
                <p class="form-text mb-0 mt-2">
                    {{ $persen >= 100 ? 'Kuota penuh. Kembalikan buku dulu sebelum meminjam lagi.' : 'Anda masih bisa meminjam ' . max(0, $pengguna->batas_maximal - $dipinjam) . ' buku lagi.' }}
                </p>
            </div>
        </div>

        <div class="card {{ $pengguna->denda > 0 ? 'card-danger' : '' }}">
            <div class="card-body">
                <div class="stat-label">Denda saat ini</div>
                <div class="stat-value text-money {{ $pengguna->denda > 0 ? 'text-danger' : '' }}">
                    Rp{{ number_format($pengguna->denda, 0, ',', '.') }}
                </div>
                <p class="form-text mb-0 mt-2">
                    {{ $pengguna->denda > 0 ? 'Silakan lunasi di meja petugas perpustakaan.' : 'Tidak ada denda. Terima kasih sudah tepat waktu.' }}
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total transaksi</div>
                    <div class="stat-value">{{ number_format($ringkasan['total_transaksi'], 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('anggota.riwayat') }}" class="btn btn-sm btn-soft-primary">Riwayat <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
