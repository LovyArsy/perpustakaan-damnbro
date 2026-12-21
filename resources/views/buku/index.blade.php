@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="page-header">
    <div>
        <h1>Data Buku</h1>
        <p class="page-subtitle">Kelola seluruh koleksi buku cetak, e-book, dan audiobook.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('buku.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Buku</a>
    </div>
</div>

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
                <a href="{{ route('buku.index') }}" class="btn btn-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Tahun</th>
                    <th class="num">Halaman</th>
                    <th>Format</th>
                    <th class="text-end">Aksi</th>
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
                @endphp
                <tr>
                    <td class="cell-id">{{ $b->isbn }}</td>
                    <td class="cell-strong">{{ $b->judul }}</td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td class="num">{{ number_format($b->jumlah_halaman, 0, ',', '.') }}</td>
                    <td><span class="tag {{ $tag }}">{{ $b->format_buku }}</span></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('buku.edit', $b) }}" class="btn btn-icon" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST" action="{{ route('buku.destroy', $b) }}"
                                  onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-icon is-danger" title="Hapus"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <i class="bi bi-inbox"></i>
                        Tidak ada buku yang cocok dengan pencarian.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="text-muted small">{{ $buku->count() }} data di halaman ini</span>
        {{ $buku->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
