@extends('layouts.app')
@section('title', $pengguna->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="{{ route('pengguna.index') }}">Data Pengguna</a> <i class="bi bi-chevron-right"></i>
            <span>{{ $pengguna->exists ? 'Edit' : 'Tambah' }}</span>
        </div>
        <h1>{{ $pengguna->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
        @if ($pengguna->exists)
            <p class="page-subtitle">ID pengguna: <span class="cell-id">{{ $pengguna->id_pengguna }}</span></p>
        @else
            <p class="page-subtitle">Daftarkan anggota baru perpustakaan.</p>
        @endif
    </div>
</div>

@include('layouts.partials.errors')

<form method="POST" action="{{ $pengguna->exists ? route('pengguna.update', $pengguna) : route('pengguna.store') }}" class="card form-card">
    @csrf
    @if ($pengguna->exists) @method('PUT') @endif

    <div class="card-body">
        <h2 class="form-section-title">Data diri</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label" for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
                <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                       class="form-control @error('nama_lengkap') is-invalid @enderror">
                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $pengguna->tanggal_lahir?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="alamat_lengkap">Alamat</label>
                <input id="alamat_lengkap" name="alamat_lengkap" value="{{ old('alamat_lengkap', $pengguna->alamat_lengkap) }}"
                       class="form-control @error('alamat_lengkap') is-invalid @enderror">
                @error('alamat_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <h2 class="form-section-title">Kontak</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <div class="input-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                </div>
                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="no_telepon">No. Telepon</label>
                <div class="input-icon">
                    <i class="bi bi-telephone"></i>
                    <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pengguna->no_telepon) }}"
                           class="form-control @error('no_telepon') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                </div>
                @error('no_telepon') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <h2 class="form-section-title">Keanggotaan</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="jenis_pengguna">Jenis</label>
                <select id="jenis_pengguna" name="jenis_pengguna" class="form-select @error('jenis_pengguna') is-invalid @enderror">
                    @foreach (['Mahasiswa', 'Dosen', 'Umum'] as $j)
                        <option @selected(old('jenis_pengguna', $pengguna->jenis_pengguna) === $j)>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jenis_pengguna') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="status_akun">Status Akun</label>
                <select id="status_akun" name="status_akun" class="form-select @error('status_akun') is-invalid @enderror">
                    @foreach (['Aktif', 'Nonaktif', 'Diblokir'] as $s)
                        <option @selected(old('status_akun', $pengguna->status_akun) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status_akun') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary"><i class="bi bi-check2"></i> Simpan</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
