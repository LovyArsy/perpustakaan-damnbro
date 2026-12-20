@extends('layouts.app')
@section('title', 'Cek Hasil Uji')
@section('content')
@php
    $lulus = fn ($ok) => $ok
        ? '<span class="badge bg-success">LULUS</span>'
        : '<span class="badge bg-danger">GAGAL</span>';
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Cek Konsistensi Data Setelah Stress Test</h3>
    <span class="text-muted small">Dicek {{ now()->format('d-m-Y H:i:s') }} · {{ $waktu }} ms</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card card-body">
        <div class="text-muted small">Total peminjaman</div>
        <h4 class="mb-0">{{ number_format($jumlah['peminjaman'], 0, ',', '.') }}</h4>
    </div></div>
    <div class="col-md-4"><div class="card card-body">
        <div class="text-muted small">Total detail peminjaman</div>
        <h4 class="mb-0">{{ number_format($jumlah['peminjaman_detail'], 0, ',', '.') }}</h4>
    </div></div>
    <div class="col-md-4"><div class="card card-body">
        <div class="text-muted small">Transaksi pinjam hari ini</div>
        <h4 class="mb-0">{{ number_format($jumlah['transaksi_hari_ini'], 0, ',', '.') }}</h4>
    </div></div>
</div>

<table class="table bg-white align-middle">
    <thead><tr><th>#</th><th>Pemeriksaan</th><th>Hasil</th><th>Status</th></tr></thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Tidak ada eksemplar yang tercatat di 2 peminjaman aktif sekaligus</td>
            <td>{{ count($dobel) }} eksemplar bermasalah</td>
            <td>{!! $lulus(count($dobel) === 0) !!}</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Jumlah eksemplar berstatus Dipinjam = jumlah detail peminjaman aktif</td>
            <td>{{ number_format($eksemplarDipinjam, 0, ',', '.') }} vs {{ number_format($detailAktif, 0, ',', '.') }}</td>
            <td>{!! $lulus($eksemplarDipinjam === $detailAktif) !!}</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Tidak ada pengguna yang melebihi batas pinjam (transaksi hari ini)</td>
            <td>{{ count($lewatBatas) }} pengguna bermasalah</td>
            <td>{!! $lulus(count($lewatBatas) === 0) !!}</td>
        </tr>
        <tr>
            <td>4</td>
            <td>Peminjaman hari ini yang belum dikembalikan (sisa uji / timeout)</td>
            <td>{{ $tertinggal->count() }} peminjaman</td>
            <td>
                @if ($tertinggal->isEmpty())
                    <span class="badge bg-success">BERSIH</span>
                @else
                    <span class="badge bg-warning text-dark">PERLU DIKEMBALIKAN</span>
                @endif
            </td>
        </tr>
    </tbody>
</table>

@if (count($dobel))
    <h5>Detail pemeriksaan 1</h5>
    <ul>@foreach ($dobel as $d)<li>{{ $d->kode_eksemplar }} ({{ $d->jumlah }} peminjaman aktif)</li>@endforeach</ul>
@endif

@if (count($lewatBatas))
    <h5>Detail pemeriksaan 3</h5>
    <ul>@foreach ($lewatBatas as $l)<li>{{ $l->id_pengguna }}: {{ $l->dipinjam }} buku, batas {{ $l->batas_maximal }}</li>@endforeach</ul>
@endif

@if ($tertinggal->isNotEmpty())
    <div class="card card-body mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Peminjaman tertinggal</h5>
            <form method="POST" action="{{ route('cek-uji.kembalikan') }}"
                  onsubmit="return confirm('Kembalikan semua peminjaman hari ini yang belum kembali?')">
                @csrf
                <button class="btn btn-sm btn-success">Kembalikan semua</button>
            </form>
        </div>
        <table class="table table-sm mb-0">
            <thead><tr><th>ID</th><th>Pengguna</th><th>Tgl Pinjam</th><th></th></tr></thead>
            <tbody>
            @foreach ($tertinggal->take(50) as $t)
                <tr>
                    <td>{{ $t->id_peminjaman }}</td>
                    <td>{{ $t->id_pengguna }}</td>
                    <td>{{ $t->tanggal_pinjam }}</td>
                    <td><a href="{{ route('peminjaman.show', $t->id_peminjaman) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @if ($tertinggal->count() > 50)
            <div class="text-muted small mt-2">Menampilkan 50 dari {{ $tertinggal->count() }}.</div>
        @endif
    </div>
@endif

<h5>Metrik MySQL</h5>
<table class="table table-sm bg-white w-auto">
    @foreach ($status as $nama => $nilai)
        <tr><td>{{ $nama }}</td><td class="text-end"><strong>{{ number_format((float) $nilai, 0, ',', '.') }}</strong></td></tr>
    @endforeach
</table>
<p class="text-muted small">
    Innodb_row_lock_waits dan Innodb_row_lock_time bersifat kumulatif sejak MySQL dinyalakan.
    Catat nilainya sebelum dan sesudah run, lalu kurangkan.
</p>
@endsection
