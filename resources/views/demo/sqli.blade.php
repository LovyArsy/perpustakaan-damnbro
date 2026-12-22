@extends('layouts.app')
@section('title', 'Demo SQL Injection')
@section('content')
<h3>Demo SQL Injection: versi
    <span class="badge {{ $versi === 'RENTAN' ? 'bg-danger' : 'bg-success' }}">{{ $versi }}</span></h3>

<form class="row g-2 my-3">
    <div class="col-md-9"><input name="q" value="{{ $q }}" class="form-control" placeholder="Judul buku persis"></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Cari</button></div>
</form>

<div class="card card-body mb-3">
    <small class="text-muted">Query yang dikirim ke MySQL:</small>
    <code>{{ $sql }}</code>
    @if ($versi === 'AMAN')
        <small class="text-muted mt-1">Nilai untuk tanda ? dikirim terpisah: <code>{{ $q }}</code></small>
    @endif
</div>

@if ($error)
    <div class="alert alert-warning"><strong>Error MySQL:</strong> {{ $error }}</div>
@endif

<table class="table table-sm bg-white">
    <thead><tr><th>Kolom 1 (isbn)</th><th>Kolom 2 (judul)</th></tr></thead>
    <tbody>
    @forelse ($hasil as $h)
        <tr><td>{{ $h->isbn }}</td><td>{{ $h->judul }}</td></tr>
    @empty
        <tr><td colspan="2" class="text-muted text-center">Tidak ada hasil.</td></tr>
    @endforelse
    </tbody>
</table>
<p>
    <a href="{{ url('/demo/sqli-rentan') }}">Versi rentan</a> ·
    <a href="{{ url('/demo/sqli-aman') }}">Versi aman</a>
</p>
@endsection