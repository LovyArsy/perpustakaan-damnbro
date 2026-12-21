@extends('layouts.app')
@section('title', 'Riwayat Pinjam')
@section('content')
@php
    $filter = [
        ''          => 'Semua',
        'dipinjam'  => 'Sedang dipinjam',
        'terlambat' => 'Terlambat',
        'kembali'   => 'Sudah kembali',
    ];
@endphp

<div class="page-header">
    <div>
        <h1>Riwayat Pinjam</h1>
        <p class="page-subtitle">Semua peminjaman atas nama {{ $pengguna->nama_lengkap }}.</p>
    </div>
</div>

@include('layouts.partials.errors')

<div class="card table-card">
    <div class="filter-bar">
        <nav class="filter-tabs" aria-label="Filter status">
            @foreach ($filter as $nilai => $label)
                <a href="{{ route('anggota.riwayat', $nilai ? ['status' => $nilai] : []) }}"
                   class="filter-tab {{ (string) request('status') === $nilai ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    @include('anggota.partials.daftar-pinjam', [
        'daftar' => $peminjaman,
        'kosong' => request('status') ? 'Tidak ada peminjaman dengan status ini.' : 'Anda belum pernah meminjam buku.',
    ])

    <div class="table-footer">
        <span class="text-muted small">{{ $peminjaman->count() }} transaksi di halaman ini</span>
        {{ $peminjaman->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
