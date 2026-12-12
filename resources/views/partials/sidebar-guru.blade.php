<nav class="nav flex-column gap-1" aria-label="Menu Guru">
    <div class="sidebar-heading">Beranda</div>
    <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
    </a>

    @if(Route::has('guru.kelas-saya.index'))
        <div class="sidebar-heading">Mengajar</div>
        <a href="{{ route('guru.kelas-saya.index') }}" class="nav-link {{ request()->routeIs('guru.kelas-saya.*') ? 'active' : '' }}">
            <i class="bi bi-easel" aria-hidden="true"></i> Kelas Saya
        </a>
    @endif
</nav>
