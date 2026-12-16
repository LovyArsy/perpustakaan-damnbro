@extends('layouts.app')
@section('title', 'Detail ' . $peminjaman->id_peminjaman)
@section('content')
<h3>Peminjaman {{ $peminjaman->id_peminjaman }}</h3>

<div class="card card-body mb-3">
    <div class="row">
        <div class="col-md-6">
            <strong>Pengguna:</strong> {{ $peminjaman->pengguna->nama_lengkap }} ({{ $peminjaman->id_pengguna }})<br>
            <strong>Jenis:</strong> {{ $peminjaman->pengguna->jenis_pengguna }}<br>
            <strong>Denda saat ini:</strong> Rp{{ number_format($peminjaman->pengguna->denda, 0, ',', '.') }}
        </div>
        <div class="col-md-6">
            <strong>Tanggal pinjam:</strong> {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}<br>
            <strong>Jatuh tempo:</strong> {{ $peminjaman->tanggal_harus_kembali->format('d-m-Y') }}<br>
            <strong>Tanggal kembali:</strong> {{ $peminjaman->tanggal_kembali?->format('d-m-Y') ?? 'Belum dikembalikan' }}
        </div>
    </div>
</div>

@if ($peminjaman->tanggal_kembali === null)
<form method="POST" action="{{ route('peminjaman.kembali', $peminjaman) }}"
      onsubmit="return confirm('Proses pengembalian semua buku?')">
    @csrf
@endif
<table class="table table-sm bg-white">
    <thead><tr><th>Kode Eksemplar</th><th>Judul</th><th>Kondisi Pinjam</th><th>Kondisi Kembali</th></tr></thead>
    <tbody>
    @foreach ($peminjaman->detail as $d)
        <tr>
            <td>{{ $d->kode_eksemplar }}</td>
            <td>{{ $d->eksemplar->buku->judul }}</td>
            <td>{{ $d->kondisi_saat_pinjam }}</td>
            <td>
                @if ($peminjaman->tanggal_kembali === null)
                    <select name="kondisi[{{ $d->kode_eksemplar }}]" class="form-select form-select-sm">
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
@if ($peminjaman->tanggal_kembali === null)
    <button class="btn btn-success">Proses Pengembalian</button>
</form>
@endif
<a href="{{ route('peminjaman.index') }}" class="btn btn-secondary mt-2">Kembali ke daftar</a>
@endsection
