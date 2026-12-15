@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Buku</h3>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-6"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari judul atau ISBN"></div>
    <div class="col-md-3">
        <select name="format" class="form-select">
            <option value="">Semua format</option>
            @foreach (['Cetak', 'E-Book', 'Audiobook'] as $f)
                <option @selected(request('format') === $f)>{{ $f }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-secondary w-100">Cari</button></div>
</form>

<table class="table table-sm table-striped bg-white">
    <thead><tr><th>ISBN</th><th>Judul</th><th>Tahun</th><th>Hal.</th><th>Format</th><th></th></tr></thead>
    <tbody>
    @forelse ($buku as $b)
        <tr>
            <td>{{ $b->isbn }}</td>
            <td>{{ $b->judul }}</td>
            <td>{{ $b->tahun_terbit }}</td>
            <td>{{ $b->jumlah_halaman }}</td>
            <td>{{ $b->format_buku }}</td>
            <td class="text-end">
                <a href="{{ route('buku.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('buku.destroy', $b) }}" class="d-inline"
                      onsubmit="return confirm('Hapus buku ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $buku->links('pagination::simple-bootstrap-5') }}
@endsection
