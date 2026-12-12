@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')

@section('content')
    <x-page-header title="Dashboard Siswa" :subtitle="'Selamat datang, '.$siswa->nama_lengkap.' (NIS '.$siswa->nis.')'" />

    @if(! $kelasAktif)
        <div class="alert alert-warning mb-4">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Anda belum ditempatkan di kelas, hubungi Tata Usaha.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Kelas &amp; Jurusan"
                :value="$kelasAktif?->nama ?? 'Belum ada'"
                icon="bi-door-open"
                :subtext="$kelasAktif?->jurusan?->singkatan ?? '-'"
            />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Rata-rata Nilai Akhir"
                :value="$rataNilaiAkhir !== null ? number_format($rataNilaiAkhir, 2) : '-'"
                icon="bi-award"
                :href="route('siswa.nilai.index')"
            />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Persentase Kehadiran"
                :value="number_format($rekapPresensi['persentase'], 1).'%'"
                icon="bi-calendar-check"
                :href="route('siswa.presensi.index')"
            />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Tugas Belum Dikumpulkan"
                :value="$tugasBelumCount"
                icon="bi-clipboard-check"
                :href="route('siswa.tugas.index')"
            />
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <x-card title="Jadwal Pelajaran Hari Ini ({{ $hariIni?->label() ?? 'Hari Libur' }})">
                @if($jadwalHariIni->isEmpty())
                    <p class="small text-muted mb-0">Tidak ada jadwal pelajaran hari ini.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($jadwalHariIni as $jadwal)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $jadwal->penugasanMengajar?->mataPelajaran?->nama }}</div>
                                    <div class="small text-muted">{{ $jadwal->penugasanMengajar?->pegawai?->nama_lengkap }} &middot; Ruang {{ $jadwal->ruang ?? '-' }}</div>
                                </div>
                                <span class="badge bg-primary">{{ $jadwal->rentangJam() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <div class="col-lg-6">
            <x-card title="Tugas Mendekati Batas Waktu">
                @if($tugasMendekati->isEmpty())
                    <p class="small text-muted mb-0">Semua tugas aktif sudah dikumpulkan atau belum ada tugas baru.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($tugasMendekati as $tugas)
                            <a href="{{ route('siswa.tugas.show', $tugas) }}" class="list-group-item list-group-item-action px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small text-dark">{{ $tugas->judul }}</div>
                                    <div class="small text-muted">{{ $tugas->penugasanMengajar?->mataPelajaran?->nama }}</div>
                                </div>
                                <div class="text-end small">
                                    <span class="badge {{ $tugas->batas_waktu->isPast() ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $tugas->batas_waktu->diffForHumans() }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <x-card title="Grafik Nilai Akhir per Mata Pelajaran">
                <div style="height: 260px;">
                    <canvas data-chart='@json($chartNilaiMapel)' aria-label="Grafik nilai akhir per mata pelajaran"></canvas>
                </div>
            </x-card>
        </div>
        <div class="col-lg-5">
            <x-card title="Komposisi Kehadiran">
                <div style="height: 260px;">
                    <canvas data-chart='@json($chartPresensi)' aria-label="Grafik komposisi kehadiran"></canvas>
                </div>
            </x-card>
        </div>
    </div>

    <x-card title="Status Ekstrakurikuler Terakhir">
        <x-slot:header>
            <a href="{{ route('siswa.ekskul.index') }}" class="btn btn-sm btn-outline-primary">Kelola Ekskul</a>
        </x-slot:header>
        @if(! $ekskulTerakhir)
            <p class="small text-muted mb-0">Anda belum mendaftar ekstrakurikuler pada tahun ajaran ini.</p>
        @else
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">{{ $ekskulTerakhir->ekstrakurikuler?->nama }}</div>
                    <div class="small text-muted">Didaftarkan pada {{ \App\Support\Helpers::tanggalIndonesia($ekskulTerakhir->created_at) }}</div>
                </div>
                <x-badge-status :status="$ekskulTerakhir->status" />
            </div>
        @endif
    </x-card>
@endsection
