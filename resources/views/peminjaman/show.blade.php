@extends('layouts.app')
@section('title', 'Detail ' . $peminjaman->id_peminjaman)
@section('content')
@php
    $aktif = $peminjaman->tanggal_kembali === null;
    $terlambat = $aktif && $peminjaman->tanggal_harus_kembali->lt(today());
    $denda = $peminjaman->pengguna->denda;
@endphp

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="{{ route('peminjaman.index') }}">Data Peminjaman</a> <i class="bi bi-chevron-right"></i>
            <span>Detail</span>
        </div>
        <h1 class="d-flex align-items-center gap-2 flex-wrap">
            Peminjaman <span class="cell-id fs-5">{{ $peminjaman->id_peminjaman }}</span>
            @if (! $aktif)
                <span class="status status-success">Kembali</span>
            @elseif ($terlambat)
                <span class="status status-danger">Terlambat</span>
            @else
                <span class="status status-warning">Dipinjam</span>
            @endif
        </h1>
    </div>
    <div class="page-actions">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>
    </div>
</div>

<div class="row g-3 gap-section">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header-lite"><h2><i class="bi bi-person me-1"></i> Peminjam</h2></div>
            <div class="card-body">
                <dl class="info-list">
                    <div>
                        <dt>Nama</dt>
                        <dd>{{ $peminjaman->pengguna->nama_lengkap }}</dd>
                    </div>
                    <div>
                        <dt>ID Pengguna</dt>
                        <dd class="cell-id">{{ $peminjaman->id_pengguna }}</dd>
                    </div>
                    <div>
                        <dt>Jenis</dt>
                        <dd>{{ $peminjaman->pengguna->jenis_pengguna }}</dd>
                    </div>
                    <div>
                        <dt>Denda saat ini</dt>
                        <dd class="text-money {{ $denda > 0 ? 'is-danger' : '' }}">Rp{{ number_format($denda, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header-lite"><h2><i class="bi bi-calendar-event me-1"></i> Jadwal</h2></div>
            <div class="card-body">
                <dl class="info-list">
                    <div>
                        <dt>Tanggal pinjam</dt>
                        <dd>{{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}</dd>
                    </div>
                    <div>
                        <dt>Jatuh tempo</dt>
                        <dd class="{{ $terlambat ? 'is-danger' : '' }}">{{ $peminjaman->tanggal_harus_kembali->format('d-m-Y') }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal kembali</dt>
                        <dd>{{ $peminjaman->tanggal_kembali?->format('d-m-Y') ?? 'Belum dikembalikan' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>

@if ($aktif)
<form method="POST" action="{{ route('peminjaman.kembali', $peminjaman) }}"
      onsubmit="return confirm('Proses pengembalian semua buku?')">
    @csrf
@endif

<div class="card table-card">
    <div class="card-header-lite">
        <h2><i class="bi bi-book me-1"></i> Buku yang dipinjam</h2>
        <span class="text-muted small">{{ $peminjaman->detail->count() }} eksemplar</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Eksemplar</th>
                    <th>Judul</th>
                    <th>Kondisi Pinjam</th>
                    <th>Kondisi Kembali</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($peminjaman->detail as $d)
                <tr>
                    <td class="cell-id">{{ $d->kode_eksemplar }}</td>
                    <td class="cell-strong">{{ $d->eksemplar->buku->judul }}</td>
                    <td>{{ $d->kondisi_saat_pinjam }}</td>
                    <td>
                        @if ($aktif)
                            <select name="kondisi[{{ $d->kode_eksemplar }}]" class="form-select form-select-sm select-kondisi">
                                @foreach (['Baik', 'Cukup', 'Rusak Ringan', 'Rusak Berat'] as $k)
                                    <option @selected($d->kondisi_saat_pinjam === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                        @else
                            {{ $d->kondisi_saat_kembali }}
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if ($aktif)
        <div class="form-actions">
            <button class="btn btn-success"><i class="bi bi-box-arrow-in-down"></i> Proses Pengembalian</button>
            <span class="text-muted small align-self-center">Sesuaikan kondisi tiap buku sebelum memproses.</span>
        </div>
    @endif
</div>

@if ($aktif)
</form>
@endif
@endsection
