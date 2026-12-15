@extends('layouts.app')
@section('title', $pengguna->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<h3>{{ $pengguna->exists ? 'Edit Pengguna ' . $pengguna->id_pengguna : 'Tambah Pengguna' }}</h3>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ $pengguna->exists ? route('pengguna.update', $pengguna) : route('pengguna.store') }}" class="card card-body">
    @csrf
    @if ($pengguna->exists) @method('PUT') @endif

    <div class="mb-2"><label class="form-label">Nama Lengkap</label>
        <input name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" class="form-control"></div>
    <div class="row">
        <div class="col mb-2"><label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="form-control"></div>
        <div class="col mb-2"><label class="form-label">No. Telepon</label>
            <input name="no_telepon" value="{{ old('no_telepon', $pengguna->no_telepon) }}" class="form-control" placeholder="08xxxxxxxxxx"></div>
    </div>
    <div class="mb-2"><label class="form-label">Alamat</label>
        <input name="alamat_lengkap" value="{{ old('alamat_lengkap', $pengguna->alamat_lengkap) }}" class="form-control"></div>
    <div class="row">
        <div class="col mb-2"><label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pengguna->tanggal_lahir?->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col mb-2"><label class="form-label">Jenis</label>
            <select name="jenis_pengguna" class="form-select">
                @foreach (['Mahasiswa', 'Dosen', 'Umum'] as $j)<option @selected(old('jenis_pengguna', $pengguna->jenis_pengguna) === $j)>{{ $j }}</option>@endforeach
            </select></div>
        <div class="col mb-2"><label class="form-label">Status</label>
            <select name="status_akun" class="form-select">
                @foreach (['Aktif', 'Nonaktif', 'Diblokir'] as $s)<option @selected(old('status_akun', $pengguna->status_akun) === $s)>{{ $s }}</option>@endforeach
            </select></div>
    </div>
    <div class="mt-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
