@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3>Selamat datang, {{ $user->name }}</h3>
<p class="text-muted">Anda login sebagai <strong>{{ $user->role }}</strong>.</p>

<div class="list-group">
    @if (in_array($user->role, ['admin', 'petugas']))
        <a href="{{ route('peminjaman.index') }}" class="list-group-item list-group-item-action">Cari Peminjaman</a>
        <a href="{{ route('peminjaman.create') }}" class="list-group-item list-group-item-action">Peminjaman Baru</a>
        <a href="{{ route('laporan.index') }}" class="list-group-item list-group-item-action">Laporan</a>
        <a href="{{ route('cek-uji.index') }}" class="list-group-item list-group-item-action">Cek Hasil Uji</a>
    @endif
    @if ($user->role === 'admin')
        <a href="{{ route('buku.index') }}" class="list-group-item list-group-item-action">Kelola Buku</a>
        <a href="{{ route('pengguna.index') }}" class="list-group-item list-group-item-action">Kelola Pengguna</a>
    @endif
    @if ($user->role === 'anggota')
        <span class="list-group-item">Katalog buku dan riwayat pinjam saya (menyusul)</span>
    @endif
</div>
@endsection
