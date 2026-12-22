@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('content')
<div class="page-header">
    <div>
        <h1>Laporan Peminjaman {{ $tahun }}</h1>
        <p class="page-subtitle">Ringkasan aktivitas peminjaman sepanjang tahun.</p>
    </div>
    <form class="page-actions">
        <select name="tahun" class="form-select select-tahun" aria-label="Pilih tahun">
            @for ($y = date('Y'); $y >= 2021; $y--)
                <option value="{{ $y }}" @selected($y == $tahun)>{{ $y }}</option>
            @endfor
        </select>
        <button class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Tampilkan</button>
    </form>
</div>

@include('layouts.partials.errors')

<div class="row g-3 gap-section">
    <div class="col-md-6 col-xl-4">
        <div class="card stat-card">
            <span class="stat-icon"><i class="bi bi-journal-check"></i></span>
            <div>
                <div class="stat-label">Total peminjaman {{ $tahun }}</div>
                <div class="stat-value">{{ number_format($total, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card stat-card">
            <span class="stat-icon is-accent"><i class="bi bi-graph-up"></i></span>
            <div>
                <div class="stat-label">Rata-rata per bulan</div>
                <div class="stat-value">{{ number_format($total / 12, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-12 col-xl-4">
        <div class="card stat-card">
            <span class="stat-icon is-success"><i class="bi bi-trophy"></i></span>
            <div class="min-w-0">
                <div class="stat-label">Buku terpopuler</div>
                <div class="fw-semibold text-truncate">{{ $topBuku->first()->judul ?? '—' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card gap-section">
    <div class="card-header-lite">
        <h2>Total peminjaman per bulan</h2>
        <span class="query-time"><i class="bi bi-lightning-charge-fill"></i> {{ $waktuBulan }} ms</span>
    </div>
    <div class="chart-wrap">
        <canvas id="grafik"></canvas>
    </div>
</div>

<div class="card table-card">
    <div class="card-header-lite">
        <h2>10 buku paling sering dipinjam</h2>
        <span class="query-time"><i class="bi bi-lightning-charge-fill"></i> {{ $waktuTop }} ms</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="col-rank">#</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th class="num">Jumlah dipinjam</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($topBuku as $i => $b)
                <tr>
                    <td><span class="rank {{ $i < 3 ? 'top-' . ($i + 1) : '' }}">{{ $i + 1 }}</span></td>
                    <td class="cell-id">{{ $b->isbn }}</td>
                    <td class="cell-strong">{{ $b->judul }}</td>
                    <td class="num fw-semibold">{{ number_format($b->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="bi bi-bar-chart"></i>
                        Belum ada data peminjaman untuk tahun ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6b7686';

    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: @json($labelBulan),
            datasets: [{
                label: 'Peminjaman',
                data: @json($perBulan),
                backgroundColor: '#2457a6',
                hoverBackgroundColor: '#d98a1c',
                borderRadius: 6,
                maxBarThickness: 42
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: (c) => ' ' + c.parsed.y.toLocaleString('id-ID') + ' peminjaman' }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#eef1f5' },
                    border: { display: false },
                    ticks: { callback: (v) => v.toLocaleString('id-ID') }
                }
            }
        }
    });
</script>
@endpush
