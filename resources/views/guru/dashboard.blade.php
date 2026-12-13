@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')

@section('content')
    <x-page-header title="Dashboard Guru" subtitle="Ringkasan kelas yang diampu, jadwal hari ini, dan tugas menunggu penilaian." />

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat-card label="Kelas Diampu" :value="$jumlahKelas" icon="bi-easel" :href="route('guru.kelas-saya.index')" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card label="Mata Pelajaran" :value="$jumlahMapel" icon="bi-book" subtext="Aktif semester ini" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card label="Total Siswa Diajar" :value="$totalSiswa" icon="bi-people" subtext="Siswa aktif kelas diampu" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Tugas Belum Dinilai"
                :value="$tugasMenungguNilai"
                icon="bi-clipboard-check"
                :subtext="$tugasMenungguNilai > 0 ? 'Menunggu koreksi' : 'Semua terkoreksi'"
            />
        </div>
    </div>

    @php
        $jumlahJadwalHariIni = $jadwalHariIni->count();
        $sudahPresensiHariIni = $jadwalHariIni->filter(fn ($j) => isset($presensiHariIniMap[$j->penugasan_mengajar_id]))->count();
    @endphp

    <div class="row g-4">
        <div class="col-lg-6">
            <x-card title="Jadwal Mengajar Hari Ini ({{ $hariIni?->label() ?? 'Hari Libur' }})">
                @if($jumlahJadwalHariIni > 0)
                    <x-slot:header>
                        <span class="badge rounded-pill px-2 py-1 {{ $sudahPresensiHariIni === $jumlahJadwalHariIni ? 'badge-soft-success' : 'badge-soft-warning' }}">
                            Presensi {{ $sudahPresensiHariIni }}/{{ $jumlahJadwalHariIni }} sesi
                        </span>
                    </x-slot:header>
                @endif
                @if($jadwalHariIni->isEmpty())
                    <x-empty-state icon="bi-calendar-check" title="Tidak ada jadwal mengajar hari ini" description="Anda dapat mengelola nilai, materi, dan tugas melalui menu Kelas Saya." :action-url="route('guru.kelas-saya.index')" action-label="Buka Kelas Saya" />
                @else
                    <div class="list-group list-group-flush">
                        @foreach($jadwalHariIni as $jadwal)
                            @php($pm = $jadwal->penugasanMengajar)
                            <div class="list-group-item px-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="badge rounded-pill badge-soft-primary mb-1">{{ $jadwal->rentangJam() }}</span>
                                    <div class="fw-semibold">{{ $pm->mataPelajaran?->nama }}</div>
                                    <div class="small text-muted">{{ $pm->kelas?->nama }} &middot; Ruang {{ $jadwal->ruang ?? '-' }}</div>
                                </div>
                                <div>
                                    @if(isset($presensiHariIniMap[$pm->id]))
                                        <a href="{{ route('guru.presensi.show', [$pm, $presensiHariIniMap[$pm->id]]) }}" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Presensi Tercatat
                                        </a>
                                    @else
                                        <a href="{{ route('guru.presensi.create', $pm) }}" class="btn btn-sm btn-primary">
                                            Isi Presensi Hari Ini
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <div class="col-lg-6">
            <x-card title="Rata-rata Nilai Akhir per Kelas Diampu">
                <x-slot:header>
                    <a href="{{ route('guru.kelas-saya.index') }}" class="btn btn-sm btn-outline-primary">Kelola Kelas</a>
                </x-slot:header>
                <div style="height: 280px;">
                    <canvas data-chart='@json($chartRataKelas)' aria-label="Grafik rata-rata nilai akhir kelas"></canvas>
                </div>
            </x-card>
        </div>
    </div>
@endsection
