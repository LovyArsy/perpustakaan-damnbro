@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="page-header">
    <div>
        <h1>Data Peminjaman</h1>
        <p class="page-subtitle">Riwayat transaksi peminjaman dan status pengembaliannya.</p>
    </div>
    <div class="page-actions">
        <span class="query-time" title="Waktu eksekusi query"><i class="bi bi-lightning-charge-fill"></i> {{ $waktu }} ms</span>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary"><i class="bi bi-journal-plus"></i> Peminjaman Baru</a>
    </div>
</div>

@include('layouts.partials.errors')

<div class="card table-card">
    <form class="filter-bar row g-2 mx-0">
        <div class="col-lg-4 ps-lg-0">
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="ID peminjaman, ID pengguna, atau nama">
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="dipinjam"  @selected(request('status') === 'dipinjam')>Sedang dipinjam</option>
                <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
                <option value="kembali"   @selected(request('status') === 'kembali')>Sudah kembali</option>
            </select>
        </div>
        <div class="col-sm-6 col-lg-2">
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal">
        </div>
        <div class="col-sm-6 col-lg-2">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal">
        </div>
        <div class="col-sm-6 col-lg-2 pe-lg-0 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            @if (request()->hasAny(['cari', 'status', 'dari', 'sampai']))
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengguna</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($peminjaman as $p)
                <tr>
                    <td class="cell-id">{{ $p->id_peminjaman }}</td>
                    <td>
                        <span class="cell-strong">{{ $p->pengguna->nama_lengkap }}</span>
                        <span class="cell-sub cell-id">{{ $p->id_pengguna }}</span>
                    </td>
                    <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                    <td>{{ $p->tanggal_harus_kembali->format('d-m-Y') }}</td>
                    <td>{{ $p->tanggal_kembali?->format('d-m-Y') ?? '—' }}</td>
                    <td>
                        @if ($p->tanggal_kembali)
                            <span class="status status-success">Kembali</span>
                        @elseif ($p->tanggal_harus_kembali->lt(today()))
                            <span class="status status-danger">Terlambat</span>
                        @else
                            <span class="status status-warning">Dipinjam</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-soft-primary">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bi bi-journal-x"></i>
                        Tidak ada peminjaman yang cocok dengan filter.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="text-muted small">{{ $peminjaman->count() }} data di halaman ini</span>
        {{ $peminjaman->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
