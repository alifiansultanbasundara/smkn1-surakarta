@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
    <x-page-header title="Dashboard Admin" subtitle="Ringkasan data master sekolah, akademik, dan konten publik." />

    @if($siswaTanpaKelasCount > 0 || $penugasanTanpaJadwalCount > 0)
        <div class="alert alert-warning d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
            <div>
                <strong><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Perhatian Integritas Data:</strong>
                @if($siswaTanpaKelasCount > 0)
                    <span>{{ $siswaTanpaKelasCount }} siswa aktif belum memiliki kelas.</span>
                @endif
                @if($penugasanTanpaJadwalCount > 0)
                    <span>{{ $penugasanTanpaJadwalCount }} penugasan mengajar belum memiliki jadwal.</span>
                @endif
            </div>
            <div class="d-flex gap-2">
                @if($siswaTanpaKelasCount > 0)
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-dark">Cek Siswa</a>
                @endif
                @if($penugasanTanpaJadwalCount > 0)
                    <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-sm btn-outline-dark">Cek Penugasan</a>
                @endif
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Siswa Aktif" :value="$statistik['siswa_aktif']" icon="bi-people-fill" :href="route('admin.siswa.index')" />
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Guru Aktif" :value="$statistik['guru_aktif']" icon="bi-person-workspace" :href="route('admin.pegawai.index')" />
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Kelas" :value="$statistik['kelas']" icon="bi-door-open" :href="route('admin.kelas.index')" />
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Jurusan" :value="$statistik['jurusan']" icon="bi-diagram-3" :href="route('admin.jurusan.index')" />
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Ekskul Menunggu" :value="$statistik['ekskul_menunggu']" icon="bi-hourglass-split" :href="route('admin.pendaftaran-ekskul.index')" />
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <x-stat-card label="Lowongan Buka" :value="$statistik['lowongan_buka']" icon="bi-megaphone" :href="route('admin.lowongan-bkk.index')" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <x-card title="Sebaran Siswa Aktif per Jurusan">
                <div style="height: 280px;">
                    <canvas data-chart='@json($chartJurusan)' aria-label="Grafik jumlah siswa per jurusan"></canvas>
                </div>
            </x-card>
        </div>
        <div class="col-lg-5">
            <x-card title="Komposisi Siswa Laki-laki &amp; Perempuan">
                <div style="height: 280px;">
                    <canvas data-chart='@json($chartGender)' aria-label="Grafik komposisi gender siswa"></canvas>
                </div>
            </x-card>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <x-card title="Antrean Persetujuan Ekskul Terbaru">
                <x-slot:header>
                    <a href="{{ route('admin.pendaftaran-ekskul.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                </x-slot:header>
                @if($ekskulMenunggu->isEmpty())
                    <p class="small text-muted mb-0">Tidak ada pendaftaran yang menunggu persetujuan.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($ekskulMenunggu as $item)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $item->siswa?->nama_lengkap }}</div>
                                    <div class="small text-muted">
                                        {{ $item->siswa?->riwayatKelasAktif?->kelas?->nama ?? '-' }} &middot; {{ $item->ekstrakurikuler?->nama }}
                                    </div>
                                </div>
                                <x-badge-status :status="$item->status" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        <div class="col-lg-6">
            <x-card title="Berita Terbaru">
                <x-slot:header>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                </x-slot:header>
                @if($beritaTerbaru->isEmpty())
                    <p class="small text-muted mb-0">Belum ada berita.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($beritaTerbaru as $berita)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                                <div class="text-truncate">
                                    <div class="fw-semibold small text-truncate">{{ $berita->judul }}</div>
                                    <div class="small text-muted">{{ \App\Support\Helpers::tanggalIndonesia($berita->terbit_pada ?? $berita->created_at) }}</div>
                                </div>
                                <x-badge-status :status="$berita->status" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>
    </div>
@endsection
