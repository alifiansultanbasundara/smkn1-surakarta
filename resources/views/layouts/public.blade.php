<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Website resmi SMK N 1 Surakarta: informasi profil sekolah, kompetensi keahlian, ekstrakurikuler, berita kegiatan, galeri, dan BKK.')">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.navbar-public')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" id="btn-back-to-top" class="btn btn-primary rounded-circle shadow" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    @stack('scripts')
</body>
</html>
