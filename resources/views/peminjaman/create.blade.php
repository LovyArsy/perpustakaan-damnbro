@extends('layouts.app')
@section('title', 'Peminjaman Baru')
@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="{{ route('peminjaman.index') }}">Data Peminjaman</a> <i class="bi bi-chevron-right"></i>
            <span>Baru</span>
        </div>
        <h1>Peminjaman Baru</h1>
        <p class="page-subtitle">Masukkan ID anggota dan kode eksemplar yang akan dipinjam.</p>
    </div>
</div>

@include('layouts.partials.errors')

<form method="POST" action="{{ route('peminjaman.store') }}" class="card form-card">
    @csrf
    <div class="card-body">
        <h2 class="form-section-title">Peminjam</h2>
        <div class="mb-4 field-narrow">
            <label class="form-label" for="id_pengguna">ID Pengguna <span class="req">*</span></label>
            <div class="input-icon">
                <i class="bi bi-person-vcard"></i>
                <input id="id_pengguna" name="id_pengguna" value="{{ old('id_pengguna') }}"
                       class="form-control" placeholder="USR000123" required>
            </div>
        </div>

        <h2 class="form-section-title">Eksemplar (maks. 3)</h2>
        <div class="eksemplar-list field-narrow mb-3">
            @for ($i = 0; $i < 3; $i++)
                <div class="eksemplar-item">
                    <span class="num">{{ $i + 1 }}</span>
                    <input name="kode_eksemplar[]" value="{{ old("kode_eksemplar.$i") }}"
                           class="form-control" placeholder="EKS0000000" aria-label="Kode eksemplar {{ $i + 1 }}">
                </div>
            @endfor
        </div>

        <div class="hint-box">
            <i class="bi bi-info-circle-fill"></i>
            <div>
                Contoh eksemplar tersedia:
                @foreach ($contoh as $kode)
                    <code>{{ $kode }}</code>
                @endforeach
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Proses Peminjaman</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
