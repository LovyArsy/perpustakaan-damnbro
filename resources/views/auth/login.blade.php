@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="auth-card">
    <div class="auth-aside">
        <div>
            <span class="sidebar-brand-icon"><i class="bi bi-book-half"></i></span>
            <h2>Sistem Informasi Perpustakaan</h2>
            <p>Kelola koleksi, sirkulasi peminjaman, dan laporan perpustakaan dalam satu tempat.</p>
            <ul class="auth-features">
                <li><i class="bi bi-check2-circle"></i>Pencatatan peminjaman &amp; pengembalian</li>
                <li><i class="bi bi-check2-circle"></i>Manajemen buku dan anggota</li>
                <li><i class="bi bi-check2-circle"></i>Laporan statistik tahunan</li>
            </ul>
        </div>
        <small class="text-white-50">&copy; {{ date('Y') }} Perpustakaan</small>
    </div>

    <div class="auth-form">
        <h1>Selamat datang</h1>
        <p class="auth-subtitle">Masuk dengan akun yang terdaftar untuk melanjutkan.</p>

        @error('email')
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ $message }}</div>
            </div>
        @enderror

        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <div class="input-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com" autocomplete="username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="••••••••" autocomplete="current-password" required>
                </div>
            </div>
            <button class="btn btn-primary w-100 py-2">
                Masuk <i class="bi bi-arrow-right"></i>
            </button>
        </form>
    </div>
</div>
@endsection
