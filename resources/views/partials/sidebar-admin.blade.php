<nav class="nav flex-column gap-1" aria-label="Menu Admin">
    <div class="sidebar-heading">Beranda</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
    </a>

    @if(Route::has('admin.siswa.index'))
        <div class="sidebar-heading">Data Master</div>
        <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <i class="bi bi-people" aria-hidden="true"></i> Siswa
        </a>
        <a href="{{ route('admin.pegawai.index') }}" class="nav-link {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge" aria-hidden="true"></i> Guru &amp; Karyawan
        </a>
        <a href="{{ route('admin.tahun-ajaran.index') }}" class="nav-link {{ request()->routeIs('admin.tahun-ajaran.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-range" aria-hidden="true"></i> Tahun Ajaran
        </a>
        <a href="{{ route('admin.jurusan.index') }}" class="nav-link {{ request()->routeIs('admin.jurusan.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3" aria-hidden="true"></i> Kompetensi Keahlian
        </a>
        <a href="{{ route('admin.kelas.index') }}" class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
            <i class="bi bi-door-open" aria-hidden="true"></i> Kelas
        </a>
        <a href="{{ route('admin.mata-pelajaran.index') }}" class="nav-link {{ request()->routeIs('admin.mata-pelajaran.*') ? 'active' : '' }}">
            <i class="bi bi-book" aria-hidden="true"></i> Mata Pelajaran
        </a>
    @endif

    @if(Route::has('admin.penugasan-mengajar.index'))
        <div class="sidebar-heading">Akademik</div>
        <a href="{{ route('admin.penugasan-mengajar.index') }}" class="nav-link {{ request()->routeIs('admin.penugasan-mengajar.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-week" aria-hidden="true"></i> Penugasan &amp; Jadwal
        </a>
        <a href="{{ route('admin.jadwal-mingguan') }}" class="nav-link {{ request()->routeIs('admin.jadwal-mingguan') ? 'active' : '' }}">
            <i class="bi bi-table" aria-hidden="true"></i> Jadwal Mingguan
        </a>
    @endif

    @if(Route::has('admin.berita.index'))
        <div class="sidebar-heading">Konten Publik</div>
        <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper" aria-hidden="true"></i> Berita
        </a>
        <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
            <i class="bi bi-images" aria-hidden="true"></i> Galeri
        </a>
        <a href="{{ route('admin.profil-sekolah.index') }}" class="nav-link {{ request()->routeIs('admin.profil-sekolah.*') ? 'active' : '' }}">
            <i class="bi bi-building" aria-hidden="true"></i> Tabel Profil Sekolah
        </a>
        <a href="{{ route('admin.mitra-industri.index') }}" class="nav-link {{ request()->routeIs('admin.mitra-industri.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase" aria-hidden="true"></i> Mitra Industri
        </a>
        <a href="{{ route('admin.lowongan-bkk.index') }}" class="nav-link {{ request()->routeIs('admin.lowongan-bkk.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone" aria-hidden="true"></i> Lowongan BKK
        </a>
    @endif

    @if(Route::has('admin.ekstrakurikuler.index'))
        <div class="sidebar-heading">Kegiatan</div>
        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="nav-link {{ request()->routeIs('admin.ekstrakurikuler.*') ? 'active' : '' }}">
            <i class="bi bi-trophy" aria-hidden="true"></i> Ekstrakurikuler
        </a>
        @if(Route::has('admin.pendaftaran-ekskul.index'))
            <a href="{{ route('admin.pendaftaran-ekskul.index') }}" class="nav-link {{ request()->routeIs('admin.pendaftaran-ekskul.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square" aria-hidden="true"></i> Persetujuan Ekskul
            </a>
        @endif
    @endif

    @if(Route::has('admin.pengaturan.edit'))
        <div class="sidebar-heading">Pengaturan</div>
        <a href="{{ route('admin.pengaturan.edit') }}" class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
            <i class="bi bi-gear" aria-hidden="true"></i> Pengaturan Situs
        </a>
    @endif
</nav>
