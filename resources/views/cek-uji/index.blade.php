@extends('layouts.app')
@section('title', 'Cek Hasil Uji')
@section('content')
@php
    $lulus = fn ($ok) => $ok
        ? '<span class="status status-success">LULUS</span>'
        : '<span class="status status-danger">GAGAL</span>';

    $cek1 = count($dobel) === 0;
    $cek2 = $eksemplarDipinjam === $detailAktif;
    $cek3 = count($lewatBatas) === 0;
    $cek4 = $tertinggal->isEmpty();
    $semuaLulus = $cek1 && $cek2 && $cek3;
@endphp

<div class="page-header">
    <div>
        <h1>Cek Konsistensi Data</h1>
        <p class="page-subtitle">Validasi integritas data setelah stress test (JMeter).</p>
    </div>
    <div class="page-actions">
        <span class="query-time"><i class="bi bi-clock-history"></i> {{ now()->format('d-m-Y H:i:s') }}</span>
        <span class="query-time"><i class="bi bi-lightning-charge-fill"></i> {{ $waktu }} ms</span>
        <a href="{{ route('cek-uji.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Cek ulang</a>
    </div>
</div>

@if ($semuaLulus)
    <div class="alert alert-success">
        <i class="bi bi-shield-check"></i>
        <div><strong>Data konsisten.</strong> Semua pemeriksaan integritas lulus.</div>
    </div>
@else
    <div class="alert alert-danger">
        <i class="bi bi-shield-exclamation"></i>
        <div><strong>Ditemukan inkonsistensi.</strong> Lihat rincian pemeriksaan di bawah.</div>
    </div>
@endif

<div class="row g-3 gap-section">
    <div class="col-md-4">
        <div class="card stat-card">
            <span class="stat-icon"><i class="bi bi-journal-text"></i></span>
            <div>
                <div class="stat-label">Total peminjaman</div>
                <div class="stat-value">{{ number_format($jumlah['peminjaman'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <span class="stat-icon is-accent"><i class="bi bi-list-ul"></i></span>
            <div>
                <div class="stat-label">Total detail peminjaman</div>
                <div class="stat-value">{{ number_format($jumlah['peminjaman_detail'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <span class="stat-icon is-success"><i class="bi bi-calendar-check"></i></span>
            <div>
                <div class="stat-label">Transaksi pinjam hari ini</div>
                <div class="stat-value">{{ number_format($jumlah['transaksi_hari_ini'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card gap-section">
    <div class="card-header-lite"><h2>Hasil pemeriksaan</h2></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th class="col-rank">#</th><th>Pemeriksaan</th><th>Hasil</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr class="{{ $cek1 ? 'check-row-pass' : 'check-row-fail' }}">
                    <td>1</td>
                    <td>Tidak ada eksemplar yang tercatat di 2 peminjaman aktif sekaligus</td>
                    <td>{{ count($dobel) }} eksemplar bermasalah</td>
                    <td>{!! $lulus($cek1) !!}</td>
                </tr>
                <tr class="{{ $cek2 ? 'check-row-pass' : 'check-row-fail' }}">
                    <td>2</td>
                    <td>Jumlah eksemplar berstatus Dipinjam = jumlah detail peminjaman aktif</td>
                    <td class="text-money">{{ number_format($eksemplarDipinjam, 0, ',', '.') }} vs {{ number_format($detailAktif, 0, ',', '.') }}</td>
                    <td>{!! $lulus($cek2) !!}</td>
                </tr>
                <tr class="{{ $cek3 ? 'check-row-pass' : 'check-row-fail' }}">
                    <td>3</td>
                    <td>Tidak ada pengguna yang melebihi batas pinjam (transaksi hari ini)</td>
                    <td>{{ count($lewatBatas) }} pengguna bermasalah</td>
                    <td>{!! $lulus($cek3) !!}</td>
                </tr>
                <tr class="{{ $cek4 ? 'check-row-pass' : 'check-row-warn' }}">
                    <td>4</td>
                    <td>Peminjaman hari ini yang belum dikembalikan (sisa uji / timeout)</td>
                    <td>{{ $tertinggal->count() }} peminjaman</td>
                    <td>
                        @if ($cek4)
                            <span class="status status-success">BERSIH</span>
                        @else
                            <span class="status status-warning">PERLU DIKEMBALIKAN</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@if (count($dobel) || count($lewatBatas))
<div class="row g-3 gap-section">
    @if (count($dobel))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header-lite"><h2>Detail pemeriksaan 1</h2></div>
                <ul class="issue-list">
                    @foreach ($dobel as $d)
                        <li><span class="cell-id">{{ $d->kode_eksemplar }}</span> — {{ $d->jumlah }} peminjaman aktif</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    @if (count($lewatBatas))
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header-lite"><h2>Detail pemeriksaan 3</h2></div>
                <ul class="issue-list">
                    @foreach ($lewatBatas as $l)
                        <li><span class="cell-id">{{ $l->id_pengguna }}</span> — {{ $l->dipinjam }} buku, batas {{ $l->batas_maximal }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
@endif

@if ($tertinggal->isNotEmpty())
    <div class="card table-card gap-section">
        <div class="card-header-lite">
            <h2>Peminjaman tertinggal</h2>
            <form method="POST" action="{{ route('cek-uji.kembalikan') }}"
                  onsubmit="return confirm('Kembalikan semua peminjaman hari ini yang belum kembali?')">
                @csrf
                <button class="btn btn-sm btn-success"><i class="bi bi-box-arrow-in-down"></i> Kembalikan semua</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Pengguna</th><th>Tgl Pinjam</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @foreach ($tertinggal->take(50) as $t)
                    <tr>
                        <td class="cell-id">{{ $t->id_peminjaman }}</td>
                        <td class="cell-id">{{ $t->id_pengguna }}</td>
                        <td>{{ $t->tanggal_pinjam }}</td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $t->id_peminjaman) }}" class="btn btn-sm btn-soft-primary">
                                Detail <i class="bi bi-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if ($tertinggal->count() > 50)
            <div class="table-footer">
                <span class="text-muted small">Menampilkan 50 dari {{ $tertinggal->count() }}.</span>
            </div>
        @endif
    </div>
@endif

<div class="card table-card">
    <div class="card-header-lite"><h2><i class="bi bi-database me-1"></i> Metrik MySQL</h2></div>
    <div class="table-responsive">
        <table class="table">
            <tbody>
            @foreach ($status as $nama => $nilai)
                <tr>
                    <td class="cell-id">{{ $nama }}</td>
                    <td class="num fw-semibold">{{ number_format((float) $nilai, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="metric-note">
        <i class="bi bi-info-circle"></i>
        <span>
            Innodb_row_lock_waits dan Innodb_row_lock_time bersifat kumulatif sejak MySQL dinyalakan.
            Catat nilainya sebelum dan sesudah run, lalu kurangkan.
        </span>
    </div>
</div>
@endsection
