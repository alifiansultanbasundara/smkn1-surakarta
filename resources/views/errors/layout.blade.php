@php
    $kode = $code ?? 500;
    $judul = $title ?? 'Terjadi Kesalahan';
    $pesan = $message ?? 'Permintaan tidak dapat diproses saat ini.';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kode }} - {{ $judul }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center bg-light px-3">
    <main class="card border-0 shadow-sm rounded-4 text-center p-4 p-sm-5" style="max-width: 480px;">
        <div class="display-3 fw-bold text-brand mb-2">{{ $kode }}</div>
        <h1 class="h4 fw-bold mb-2">{{ $judul }}</h1>
        <p class="text-muted mb-4">{{ $pesan }}</p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @auth
                <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="btn btn-outline-primary">Ke Dashboard</a>
            @endauth
        </div>
    </main>
</body>
</html>
