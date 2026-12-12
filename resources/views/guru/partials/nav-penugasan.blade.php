<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guru.kelas-saya.show') ? 'active' : 'bg-white border' }}" href="{{ route('guru.kelas-saya.show', $penugasan) }}">
            <i class="bi bi-people me-1" aria-hidden="true"></i> Daftar Siswa
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guru.penilaian.*') ? 'active' : 'bg-white border' }}" href="{{ route('guru.penilaian.index', $penugasan) }}">
            <i class="bi bi-award me-1" aria-hidden="true"></i> Nilai
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guru.materi.*') ? 'active' : 'bg-white border' }}" href="{{ route('guru.materi.index', $penugasan) }}">
            <i class="bi bi-journal-text me-1" aria-hidden="true"></i> Materi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guru.tugas.*') ? 'active' : 'bg-white border' }}" href="{{ route('guru.tugas.index', $penugasan) }}">
            <i class="bi bi-clipboard-check me-1" aria-hidden="true"></i> Tugas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guru.presensi.*') ? 'active' : 'bg-white border' }}" href="{{ route('guru.presensi.index', $penugasan) }}">
            <i class="bi bi-calendar-check me-1" aria-hidden="true"></i> Presensi
        </a>
    </li>
</ul>
