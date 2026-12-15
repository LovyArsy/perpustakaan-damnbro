@extends('layouts.app')
@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<h3>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h3>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}" class="card card-body">
    @csrf
    @if ($buku->exists) @method('PUT') @endif

    <div class="mb-2"><label class="form-label">ISBN</label>
        <input name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="form-control" @readonly($buku->exists)></div>
    <div class="mb-2"><label class="form-label">Judul</label>
        <input name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control"></div>
    <div class="row">
        <div class="col mb-2"><label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control"></div>
        <div class="col mb-2"><label class="form-label">Jumlah Halaman</label>
            <input type="number" name="jumlah_halaman" value="{{ old('jumlah_halaman', $buku->jumlah_halaman) }}" class="form-control"></div>
    </div>
    <div class="row">
        <div class="col mb-2"><label class="form-label">Format</label>
            <select name="format_buku" class="form-select">
                @foreach (['Cetak', 'E-Book', 'Audiobook'] as $f)
                    <option @selected(old('format_buku', $buku->format_buku) === $f)>{{ $f }}</option>
                @endforeach
            </select></div>
        <div class="col mb-2"><label class="form-label">Durasi Akses Digital</label>
            <input name="durasi_akses_digital" value="{{ old('durasi_akses_digital', $buku->durasi_akses_digital) }}"
                   class="form-control" placeholder="Kosongkan jika Cetak"></div>
    </div>
    <div class="mt-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
