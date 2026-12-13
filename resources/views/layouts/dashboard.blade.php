<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $sidebarPartial = match ($user?->role) {
            \App\Enums\Role::Admin => 'partials.sidebar-admin',
            \App\Enums\Role::Guru => 'partials.sidebar-guru',
            \App\Enums\Role::Siswa => 'partials.sidebar-siswa',
            default => null,
        };
    @endphp

    <div class="d-flex dashboard-wrapper">
        {{-- Sidebar Desktop --}}
        @if($sidebarPartial)
            <aside class="dashboard-sidebar d-none d-lg-flex flex-column p-3">
                <a href="{{ route($user->role->dashboardRoute()) }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-3 px-2 py-1">
                    <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMK N 1 Surakarta" height="38" style="width: auto; height: 38px; object-fit: contain;">
                    <div>
                        <div class="fw-bold lh-sm">SMK N 1 Surakarta</div>
                        <div class="small text-white-50">Portal {{ $user->role->label() }}</div>
                    </div>
                </a>
                <hr class="border-secondary opacity-25 my-2">
                @include($sidebarPartial)
            </aside>

            {{-- Sidebar Offcanvas Mobile --}}
            <div class="offcanvas offcanvas-start dashboard-sidebar text-white" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel">
                <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMK N 1 Surakarta" height="32" style="width: auto; height: 32px; object-fit: contain;">
                        <h2 class="offcanvas-title h6 fw-bold mb-0" id="sidebarMobileLabel">Portal {{ $user->role->label() }}</h2>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column p-3">
                    @include($sidebarPartial)
                </div>
            </div>
        @endif

        <div class="flex-grow-1 d-flex flex-column min-w-0">
            {{-- Topbar --}}
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-2 sticky-top">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile" aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <a href="{{ route('public.beranda') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-globe me-1" aria-hidden="true"></i> Lihat Situs
                    </a>
                </div>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-5 text-brand" aria-hidden="true"></i>
                        <span class="text-start d-none d-sm-inline">
                            <span class="fw-semibold d-block lh-1">{{ $user?->name }}</span>
                            <small class="text-muted">{{ $user?->role->label() }}</small>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="dropdown-header">
                            <div class="fw-semibold">{{ $user?->name }}</div>
                            <div class="small text-muted">{{ $user?->username }} ({{ $user?->role->label() }})</div>
                        </li>
                        @if($user?->isSiswa() && Route::has('siswa.biodata'))
                            <li><a class="dropdown-item" href="{{ route('siswa.biodata') }}"><i class="bi bi-person-vcard me-2" aria-hidden="true"></i>Biodata Saya</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="flex-grow-1 p-3 p-lg-4">
                <x-flash />

                @hasSection('breadcrumb')
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb small mb-0">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-2 small text-muted text-center text-md-start">
                &copy; {{ date('Y') }} SMK N 1 Surakarta &middot; Sistem Informasi Sekolah
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
