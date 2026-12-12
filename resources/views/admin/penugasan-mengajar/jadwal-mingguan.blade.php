@extends('layouts.dashboard')

@section('title', 'Jadwal Mingguan')

@section('content')
    <x-page-header title="Jadwal Pelajaran Mingguan" subtitle="Rekap jadwal mingguan berdasarkan kelas atau guru.">
        <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-outline-secondary">Kelola Penugasan</a>
    </x-page-header>

    <x-card class="mb-4">
        <form method="GET" action="{{ route('admin.jadwal-mingguan') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="kelas_id" class="form-label small text-muted mb-1">Filter Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $kelasId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="pegawai_id" class="form-label small text-muted mb-1">Filter Guru</label>
                <select id="pegawai_id" name="pegawai_id" class="form-select">
                    <option value="">Semua Guru</option>
                    @foreach($guruList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $pegawaiId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('admin.jadwal-mingguan') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </x-card>

    <div class="row g-3">
        @foreach(\App\Enums\HariSekolah::cases() as $hari)
            @php($slotHari = $jadwalPerHari->get($hari->value, collect()))
            <div class="col-md-6 col-lg-4">
                <x-card :title="$hari->label()" class="h-100">
                    @if($slotHari->isEmpty())
                        <p class="small text-muted mb-0">Tidak ada jadwal.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($slotHari as $slot)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-primary">{{ $slot->rentangJam() }}</span>
                                        <span class="small text-muted">{{ $slot->ruang ?? '-' }}</span>
                                    </div>
                                    <div class="fw-semibold small">{{ $slot->penugasanMengajar?->mataPelajaran?->nama }}</div>
                                    <div class="small text-muted">
                                        {{ $slot->penugasanMengajar?->kelas?->nama }} &middot; {{ $slot->penugasanMengajar?->pegawai?->nama_lengkap }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>
        @endforeach
    </div>
@endsection
