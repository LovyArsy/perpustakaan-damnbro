<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan') · Perpustakaan</title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap + ikon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- CSS eksternal milik aplikasi (public/css/perpustakaan.css) --}}
    <link href="{{ asset('css/perpustakaan.css') }}?v={{ filemtime(public_path('css/perpustakaan.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

@auth
@php
    $u = auth()->user();
    $staf = in_array($u->role, ['admin', 'petugas']);
@endphp
<div class="app-shell">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="sidebar-brand-icon"><i class="bi bi-book-half"></i></span>
            <span class="sidebar-brand-text">
                <strong>Perpustakaan</strong>
                <small>Sistem Informasi</small>
            </span>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-section">Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>

            @if ($staf)
                <div class="sidebar-section">Sirkulasi</div>
                <a href="{{ route('peminjaman.index') }}"
                   class="sidebar-link {{ request()->routeIs('peminjaman.index', 'peminjaman.show') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Data Peminjaman
                </a>
                <a href="{{ route('peminjaman.create') }}"
                   class="sidebar-link {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}">
                    <i class="bi bi-journal-plus"></i> Peminjaman Baru
                </a>

                <div class="sidebar-section">Analitik</div>
                <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
                <a href="{{ route('cek-uji.index') }}" class="sidebar-link {{ request()->routeIs('cek-uji.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-check"></i> Cek Hasil Uji
                </a>
            @endif

            @if ($u->role === 'anggota')
                <div class="sidebar-section">Perpustakaan</div>
                <a href="{{ route('anggota.katalog') }}" class="sidebar-link {{ request()->routeIs('anggota.katalog') ? 'active' : '' }}">
                    <i class="bi bi-search"></i> Katalog Buku
                </a>
                <a href="{{ route('anggota.riwayat') }}" class="sidebar-link {{ request()->routeIs('anggota.riwayat') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Pinjam
                </a>

                <div class="sidebar-section">Akun</div>
                <a href="{{ route('anggota.profil') }}" class="sidebar-link {{ request()->routeIs('anggota.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Profil &amp; Denda
                </a>
            @endif

            @if ($u->role === 'admin')
                <div class="sidebar-section">Master Data</div>
                <a href="{{ route('buku.index') }}" class="sidebar-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Kelola Buku
                </a>
                <a href="{{ route('pengguna.index') }}" class="sidebar-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Kelola Pengguna
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="avatar">{{ mb_substr($u->name, 0, 1) }}</span>
                <div class="min-w-0">
                    <div class="sidebar-user-name">{{ $u->name }}</div>
                    <div class="sidebar-user-role">{{ $u->role }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-close></div>

    {{-- ============ KONTEN ============ --}}
    <div class="app-main">
        <header class="topbar">
            <button type="button" class="topbar-toggle" data-sidebar-toggle aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <p class="topbar-title">@yield('title', 'Perpustakaan')</p>
            <span class="topbar-date">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </span>
        </header>

        <main class="app-content">
            @include('layouts.partials.flash')
            @yield('content')
        </main>

        <footer class="app-footer">
            &copy; {{ date('Y') }} Sistem Informasi Perpustakaan
        </footer>
    </div>
</div>
@else
<main class="guest-main">
    @yield('content')
</main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/perpustakaan.js') }}?v={{ filemtime(public_path('js/perpustakaan.js')) }}"></script>
@stack('scripts')
</body>
</html>
