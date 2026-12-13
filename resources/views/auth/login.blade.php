@extends('layouts.auth')

@section('title', 'Masuk Sistem')

@section('content')
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-sm-5 bg-white">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMK N 1 Surakarta" height="72" class="mb-2" style="width: auto; height: 72px; object-fit: contain;">
                <h1 class="h4 fw-bold text-brand mb-1">Portal SMK N 1 Surakarta</h1>
                <p class="text-muted small mb-0">Masuk dengan akun Admin, NIP Guru, atau NIS Siswa.</p>
            </div>

            <x-flash />

            <form method="POST" action="{{ route('login.attempt') }}" data-disable-on-submit>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label fw-medium">Username / NIP / NIS</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        class="form-control @error('username') is-invalid @enderror"
                        autocomplete="username"
                        autofocus
                        required
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-toggle-password="#password"
                            aria-label="Tampilkan atau sembunyikan password"
                        >
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk
                    </button>
                </div>
            </form>

            <div class="text-center pt-2 border-top">
                <a href="{{ route('public.beranda') }}" class="small text-decoration-none">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Beranda Sekolah
                </a>
            </div>
        </div>
    </div>
@endsection
