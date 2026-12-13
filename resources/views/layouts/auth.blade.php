<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center py-4 px-3" style="background: linear-gradient(135deg, #12294d 0%, #1b3a6b 60%, #274e8a 100%);">
    <main class="w-100" style="max-width: 420px;">
        @yield('content')
    </main>
</body>
</html>
