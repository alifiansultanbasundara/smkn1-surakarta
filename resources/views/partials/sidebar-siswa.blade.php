<nav class="nav flex-column gap-1" aria-label="Menu Siswa">
    <div class="sidebar-heading">Beranda</div>
    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
    </a>

    @if(Route::has('siswa.biodata'))
        <div class="sidebar-heading">Akademik &amp; Profil</div>
        <a href="{{ route('siswa.biodata') }}" class="nav-link {{ request()->routeIs('siswa.biodata*') ? 'active' : '' }}">
            <i class="bi bi-person-vcard" aria-hidden="true"></i> Biodata Diri
        </a>
        <a href="{{ route('siswa.nilai.index') }}" class="nav-link {{ request()->routeIs('siswa.nilai.*') ? 'active' : '' }}">
            <i class="bi bi-award" aria-hidden="true"></i> Transkrip Nilai
        </a>
        <a href="{{ route('siswa.materi.index') }}" class="nav-link {{ request()->routeIs('siswa.materi.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text" aria-hidden="true"></i> Materi Belajar
        </a>
        <a href="{{ route('siswa.tugas.index') }}" class="nav-link {{ request()->routeIs('siswa.tugas.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check" aria-hidden="true"></i> Tugas Praktik
        </a>
        <a href="{{ route('siswa.presensi.index') }}" class="nav-link {{ request()->routeIs('siswa.presensi.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check" aria-hidden="true"></i> Rekap Presensi
        </a>
        <a href="{{ route('siswa.ekskul.index') }}" class="nav-link {{ request()->routeIs('siswa.ekskul.*') ? 'active' : '' }}">
            <i class="bi bi-trophy" aria-hidden="true"></i> Ekstrakurikuler
        </a>
    @endif
</nav>
