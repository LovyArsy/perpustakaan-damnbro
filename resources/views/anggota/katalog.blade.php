@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
<div class="page-header">
    <div>
        <h1>Katalog Buku</h1>
        <p class="page-subtitle">Cari koleksi perpustakaan dan cek ketersediaannya. Peminjaman dilakukan di meja petugas.</p>
    </div>
</div>

@include('layouts.partials.errors')

<div class="card table-card">
    <form class="filter-bar row g-2 mx-0">
        <div class="col-md-6 ps-md-0">
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari judul atau ISBN">
            </div>
        </div>
        <div class="col-md-3">
            <select name="format" class="form-select">
                <option value="">Semua format</option>
                @foreach (['Cetak', 'E-Book', 'Audiobook'] as $f)
                    <option @selected(request('format') === $f)>{{ $f }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 pe-md-0 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Cari</button>
            @if (request()->hasAny(['cari', 'format']))
                <a href="{{ route('anggota.katalog') }}" class="btn btn-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tahun</th>
                    <th class="num">Halaman</th>
                    <th>Format</th>
                    <th>Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($buku as $b)
                @php
                    $tag = match ($b->format_buku) {
                        'E-Book'    => 'tag-ebook',
                        'Audiobook' => 'tag-audiobook',
                        default     => 'tag-cetak',
                    };
                    $s = $stok[$b->isbn] ?? null;
                    $tersedia = (int) ($s->tersedia ?? 0);
                    $total = (int) ($s->total ?? 0);
                @endphp
                <tr>
                    <td>
                        <span class="cell-strong">{{ $b->judul }}</span>
                        <span class="cell-sub cell-id">ISBN {{ $b->isbn }}</span>
                    </td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td class="num">{{ number_format($b->jumlah_halaman, 0, ',', '.') }}</td>
                    <td>
                        <span class="tag {{ $tag }}">{{ $b->format_buku }}</span>
                        @if ($b->durasi_akses_digital)
                            <span class="cell-sub">Akses {{ $b->durasi_akses_digital }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($total === 0)
                            <span class="status status-neutral">Belum ada eksemplar</span>
                        @elseif ($tersedia > 0)
                            <span class="status status-success">Tersedia</span>
                            <span class="cell-sub">{{ $tersedia }} dari {{ $total }} eksemplar</span>
                        @else
                            <span class="status status-danger">Sedang dipinjam semua</span>
                            <span class="cell-sub">{{ $total }} eksemplar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="bi bi-inbox"></i>
                        Tidak ada buku yang cocok dengan pencarian.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="text-muted small">{{ $buku->count() }} buku di halaman ini</span>
        {{ $buku->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
