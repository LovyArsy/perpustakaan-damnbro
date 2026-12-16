@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Peminjaman</h3>
    <span class="text-muted small">Waktu query: {{ $waktu }} ms</span>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-4"><input name="cari" value="{{ request('cari') }}" class="form-control"
                                 placeholder="ID peminjaman, ID pengguna, atau nama"></div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="dipinjam"  @selected(request('status') === 'dipinjam')>Sedang dipinjam</option>
            <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
            <option value="kembali"   @selected(request('status') === 'kembali')>Sudah kembali</option>
        </select>
    </div>
    <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
</form>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<table class="table table-sm table-striped bg-white">
    <thead><tr><th>ID</th><th>Pengguna</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($peminjaman as $p)
        <tr>
            <td>{{ $p->id_peminjaman }}</td>
            <td>{{ $p->pengguna->nama_lengkap }} <small class="text-muted">({{ $p->id_pengguna }})</small></td>
            <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
            <td>{{ $p->tanggal_harus_kembali->format('d-m-Y') }}</td>
            <td>{{ $p->tanggal_kembali?->format('d-m-Y') ?? '-' }}</td>
            <td>
                @if ($p->tanggal_kembali)
                    <span class="badge bg-success">Kembali</span>
                @elseif ($p->tanggal_harus_kembali->lt(today()))
                    <span class="badge bg-danger">Terlambat</span>
                @else
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @endif
            </td>
            <td><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $peminjaman->links('pagination::simple-bootstrap-5') }}
@endsection
