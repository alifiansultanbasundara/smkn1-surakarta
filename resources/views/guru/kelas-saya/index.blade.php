@extends('layouts.dashboard')

@section('title', 'Kelas Saya')

@section('content')
    <x-page-header title="Kelas Saya" subtitle="Daftar kelas dan mata pelajaran yang ditugaskan kepada Anda." />

    @if($penugasanList->isEmpty())
        <x-card>
            <x-empty-state icon="bi-easel" title="Belum ada penugasan mengajar" description="Tata Usaha belum menugaskan kelas dan mata pelajaran untuk akun Anda." />
        </x-card>
    @else
        <div class="row g-3">
            @foreach($penugasanList as $pm)
                @php($jumlahSiswa = (int) ($jumlahSiswaPerKelas[$pm->kelas_id] ?? 0))
                <div class="col-md-6 col-lg-4">
                    <div class="card card-elevated h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">{{ $pm->kelas?->nama }}</span>
                                <span class="small text-muted">{{ $pm->kelas?->jurusan?->singkatan }}</span>
                            </div>
                            <h2 class="h5 fw-bold mb-1">{{ $pm->mataPelajaran?->nama }}</h2>
                            <div class="small text-muted mb-3">{{ $jumlahSiswa }} siswa aktif</div>

                            @if($pm->jadwalPelajaran->isNotEmpty())
                                <div class="mb-3">
                                    @foreach($pm->jadwalPelajaran as $j)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $j->hari->label() }} {{ $j->rentangJam() }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="small text-muted mb-3">
                                {{ $pm->penilaian_count }} penilaian &middot;
                                {{ $pm->materi_count }} materi &middot;
                                {{ $pm->tugas_count }} tugas &middot;
                                {{ $pm->presensi_sesi_count }} sesi presensi
                            </div>

                            <a href="{{ route('guru.kelas-saya.show', $pm) }}" class="btn btn-primary btn-sm mt-auto align-self-start">
                                Kelola Kelas <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
