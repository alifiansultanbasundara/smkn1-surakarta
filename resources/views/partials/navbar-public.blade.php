@php
    $isBeranda = request()->routeIs('public.beranda');
@endphp

<nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-public {{ $isBeranda ? 'navbar-transparent' : '' }}" aria-label="Navigasi Utama">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('public.beranda') }}">
            <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMK N 1 Surakarta" height="38" style="width: auto; height: 38px; object-fit: contain;">
            <span>SMK N 1 Surakarta</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarPublicOffcanvas" aria-controls="navbarPublicOffcanvas" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end text-bg-dark bg-brand" tabindex="-1" id="navbarPublicOffcanvas" aria-labelledby="navbarPublicOffcanvasLabel">
            <div class="offcanvas-header">
                <h2 class="offcanvas-title h6 fw-bold" id="navbarPublicOffcanvasLabel">Menu Sekolah</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body align-items-lg-center">
                <ul class="navbar-nav ms-auto me-lg-3 mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.beranda') ? 'active' : '' }}" href="{{ route('public.beranda') }}">Beranda</a>
                    </li>
                    @if(Route::has('public.profil'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}" href="{{ route('public.profil') }}">Profil Sekolah</a>
                        </li>
                    @endif
                    @if(Route::has('public.jurusan'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.jurusan') ? 'active' : '' }}" href="{{ route('public.jurusan') }}">Kompetensi Keahlian</a>
                        </li>
                    @endif
                    @if(Route::has('public.ekskul'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.ekskul') ? 'active' : '' }}" href="{{ route('public.ekskul') }}">Ekstrakurikuler</a>
                        </li>
                    @endif
                    @if(Route::has('public.berita.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.berita.*') ? 'active' : '' }}" href="{{ route('public.berita.index') }}">Berita</a>
                        </li>
                    @endif
                    @if(Route::has('public.galeri'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.galeri') ? 'active' : '' }}" href="{{ route('public.galeri') }}">Galeri</a>
                        </li>
                    @endif
                    @if(Route::has('public.bkk'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.bkk') ? 'active' : '' }}" href="{{ route('public.bkk') }}">BKK &amp; Mitra Industri</a>
                        </li>
                    @endif
                </ul>

                <div class="d-grid d-lg-block">
                    @auth
                        <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="btn btn-accent btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1" aria-hidden="true"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-accent btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>
