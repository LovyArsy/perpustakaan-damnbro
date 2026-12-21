@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('content')
<div class="page-header">
    <div>
        <h1>Data Pengguna</h1>
        <p class="page-subtitle">Anggota perpustakaan: mahasiswa, dosen, dan umum.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
    </div>
</div>

<div class="card table-card">
    <form class="filter-bar row g-2 mx-0">
        <div class="col-md-5 ps-md-0">
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama atau ID">
            </div>
        </div>
        <div class="col-md-2">
            <select name="jenis" class="form-select">
                <option value="">Semua jenis</option>
                @foreach (['Mahasiswa', 'Dosen', 'Umum'] as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['Aktif', 'Nonaktif', 'Diblokir'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3 pe-md-0 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Cari</button>
            @if (request()->hasAny(['cari', 'jenis', 'status']))
                <a href="{{ route('pengguna.index') }}" class="btn btn-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Kontak</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th class="num">Denda</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pengguna as $p)
                @php
                    $status = match ($p->status_akun) {
                        'Aktif'    => 'status-success',
                        'Diblokir' => 'status-danger',
                        default    => 'status-neutral',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar">{{ mb_substr($p->nama_lengkap, 0, 1) }}</span>
                            <div class="min-w-0">
                                <span class="cell-strong">{{ $p->nama_lengkap }}</span>
                                <span class="cell-sub cell-id">{{ $p->id_pengguna }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        {{ $p->email }}
                        <span class="cell-sub">{{ $p->no_telepon }}</span>
                    </td>
                    <td>{{ $p->jenis_pengguna }}</td>
                    <td><span class="status {{ $status }}">{{ $p->status_akun }}</span></td>
                    <td class="num text-money {{ $p->denda > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        Rp{{ number_format($p->denda, 0, ',', '.') }}
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-icon" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST" action="{{ route('pengguna.destroy', $p) }}"
                                  onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-icon is-danger" title="Hapus"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <i class="bi bi-person-x"></i>
                        Tidak ada pengguna yang cocok dengan pencarian.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="text-muted small">{{ $pengguna->count() }} data di halaman ini</span>
        {{ $pengguna->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
