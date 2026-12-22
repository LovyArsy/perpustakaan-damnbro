@extends('layouts.app')
@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="{{ route('buku.index') }}">Data Buku</a> <i class="bi bi-chevron-right"></i>
            <span>{{ $buku->exists ? 'Edit' : 'Tambah' }}</span>
        </div>
        <h1>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>
        <p class="page-subtitle">
            {{ $buku->exists ? 'Perbarui informasi buku. ISBN tidak dapat diubah.' : 'Lengkapi data buku baru di bawah ini.' }}
        </p>
    </div>
</div>

@include('layouts.partials.errors')

<form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}" class="card form-card">
    @csrf
    @if ($buku->exists) @method('PUT') @endif

    <div class="card-body">
        <h2 class="form-section-title">Identitas buku</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label" for="isbn">ISBN <span class="req">*</span></label>
                <input id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}"
                       class="form-control @error('isbn') is-invalid @enderror" @readonly($buku->exists)>
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-7">
                <label class="form-label" for="judul">Judul <span class="req">*</span></label>
                <input id="judul" name="judul" value="{{ old('judul', $buku->judul) }}"
                       class="form-control @error('judul') is-invalid @enderror">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                       class="form-control @error('tahun_terbit') is-invalid @enderror" placeholder="mis. 2021">
                @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="jumlah_halaman">Jumlah Halaman</label>
                <input type="number" id="jumlah_halaman" name="jumlah_halaman" value="{{ old('jumlah_halaman', $buku->jumlah_halaman) }}"
                       class="form-control @error('jumlah_halaman') is-invalid @enderror">
                @error('jumlah_halaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <h2 class="form-section-title">Format &amp; akses</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="format_buku">Format</label>
                <select id="format_buku" name="format_buku" class="form-select @error('format_buku') is-invalid @enderror">
                    @foreach (['Cetak', 'E-Book', 'Audiobook'] as $f)
                        <option @selected(old('format_buku', $buku->format_buku) === $f)>{{ $f }}</option>
                    @endforeach
                </select>
                @error('format_buku') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="durasi_akses_digital">Durasi Akses Digital</label>
                <input id="durasi_akses_digital" name="durasi_akses_digital"
                       value="{{ old('durasi_akses_digital', $buku->durasi_akses_digital) }}"
                       class="form-control @error('durasi_akses_digital') is-invalid @enderror">
                <div class="form-text">Kosongkan jika format Cetak.</div>
                @error('durasi_akses_digital') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary"><i class="bi bi-check2"></i> Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
