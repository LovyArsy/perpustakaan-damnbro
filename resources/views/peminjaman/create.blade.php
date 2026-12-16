@extends('layouts.app')
@section('title', 'Peminjaman Baru')
@section('content')
<h3>Peminjaman Baru</h3>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ route('peminjaman.store') }}" class="card card-body">
    @csrf
    <div class="mb-3">
        <label class="form-label">ID Pengguna</label>
        <input name="id_pengguna" value="{{ old('id_pengguna') }}" class="form-control" placeholder="USR000123" required>
    </div>
    <label class="form-label">Kode Eksemplar (maks. 3)</label>
    @for ($i = 0; $i < 3; $i++)
        <input name="kode_eksemplar[]" value="{{ old("kode_eksemplar.$i") }}" class="form-control mb-2" placeholder="EKS0000000">
    @endfor
    <div class="form-text mb-3">Contoh eksemplar tersedia: {{ $contoh->implode(', ') }}</div>
    <div>
        <button class="btn btn-primary">Proses Peminjaman</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
