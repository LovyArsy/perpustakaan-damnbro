@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Laporan Peminjaman {{ $tahun }}</h3>
    <form class="d-flex gap-2">
        <select name="tahun" class="form-select">
            @for ($y = date('Y'); $y >= 2021; $y--)
                <option value="{{ $y }}" @selected($y == $tahun)>{{ $y }}</option>
            @endfor
        </select>
        <button class="btn btn-secondary">Tampilkan</button>
    </form>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card card-body mb-4">
    <div class="d-flex justify-content-between">
        <h5>Total peminjaman per bulan</h5>
        <span class="text-muted small">Total tahun ini: <strong>{{ number_format($total, 0, ',', '.') }}</strong>
            · waktu query: {{ $waktuBulan }} ms</span>
    </div>
    <canvas id="grafik" height="90"></canvas>
</div>

<div class="card card-body">
    <div class="d-flex justify-content-between">
        <h5>10 buku paling sering dipinjam</h5>
        <span class="text-muted small">waktu query: {{ $waktuTop }} ms</span>
    </div>
    <table class="table table-sm table-striped mb-0">
        <thead><tr><th>#</th><th>ISBN</th><th>Judul</th><th class="text-end">Jumlah dipinjam</th></tr></thead>
        <tbody>
        @forelse ($topBuku as $i => $b)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $b->isbn }}</td>
                <td>{{ $b->judul }}</td>
                <td class="text-end">{{ number_format($b->jumlah, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: @json($labelBulan),
            datasets: [{ label: 'Peminjaman', data: @json($perBulan), backgroundColor: '#0d6efd' }]
        },
        options: { plugins: { legend: { display: false } } }
    });
</script>
@endsection
