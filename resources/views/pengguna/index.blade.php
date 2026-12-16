@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Pengguna</h3>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-5"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama atau ID"></div>
    <div class="col-md-2">
        <select name="jenis" class="form-select">
            <option value="">Semua jenis</option>
            @foreach (['Mahasiswa', 'Dosen', 'Umum'] as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['Aktif', 'Nonaktif', 'Diblokir'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-secondary w-100">Cari</button></div>
</form>

<table class="table table-sm table-striped bg-white">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Jenis</th><th>Status</th><th>Denda</th><th></th></tr></thead>
    <tbody>
    @forelse ($pengguna as $p)
        <tr>
            <td>{{ $p->id_pengguna }}</td>
            <td>{{ $p->nama_lengkap }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->no_telepon }}</td>
            <td>{{ $p->jenis_pengguna }}</td>
            <td>{{ $p->status_akun }}</td>
            <td>Rp{{ number_format($p->denda, 0, ',', '.') }}</td>
            <td class="text-end">
                <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('pengguna.destroy', $p) }}" class="d-inline"
                      onsubmit="return confirm('Hapus pengguna ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $pengguna->links('pagination::simple-bootstrap-5') }}
@endsection
