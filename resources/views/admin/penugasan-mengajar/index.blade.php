@extends('layouts.dashboard')

@section('title', 'Penugasan Mengajar')

@section('content')
    <x-page-header title="Penugasan Mengajar &amp; Jadwal" subtitle="Hubungkan guru, kelas, dan mata pelajaran, lalu atur jadwal mingguan.">
        <a href="{{ route('admin.jadwal-mingguan') }}" class="btn btn-outline-primary">
            <i class="bi bi-table me-1" aria-hidden="true"></i> Lihat Jadwal Mingguan
        </a>
        <a href="{{ route('admin.penugasan-mengajar.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Penugasan
        </a>
    </x-page-header>

    <x-card>
        <form method="GET" action="{{ route('admin.penugasan-mengajar.index') }}" class="row g-2 align-items-end mb-3">
            <div class="col-md-3">
                <label for="pegawai_id" class="form-label small text-muted mb-1">Guru</label>
                <select id="pegawai_id" name="pegawai_id" class="form-select">
                    <option value="">Semua Guru</option>
                    @foreach($guruList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $pegawaiId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="kelas_id" class="form-label small text-muted mb-1">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $kelasId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="mata_pelajaran_id" class="form-label small text-muted mb-1">Mata Pelajaran</label>
                <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="form-select">
                    <option value="">Semua Mapel</option>
                    @foreach($mapelList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $mapelId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        @if($penugasanList->isEmpty())
            <x-empty-state icon="bi-calendar2-week" title="Belum ada penugasan mengajar" description="Buat penugasan guru ke kelas dan mata pelajaran." :action-url="route('admin.penugasan-mengajar.create')" action-label="Tambah Penugasan" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Guru</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Jadwal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penugasanList as $pm)
                        <tr>
                            <td class="fw-semibold">{{ $pm->pegawai?->nama_lengkap }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $pm->kelas?->nama }}</span>
                                <span class="small text-muted">{{ $pm->kelas?->jurusan?->singkatan }}</span>
                            </td>
                            <td>{{ $pm->mataPelajaran?->nama }}</td>
                            <td class="small">
                                @if($pm->jadwalPelajaran->isEmpty())
                                    <span class="badge bg-warning text-dark">Belum dijadwalkan</span>
                                @else
                                    @foreach($pm->jadwalPelajaran as $j)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $j->hari->label() }} {{ $j->rentangJam() }}
                                        </span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.penugasan-mengajar.show', $pm) }}" class="btn btn-outline-secondary btn-sm">Jadwal</a>
                                <a href="{{ route('admin.penugasan-mengajar.edit', $pm) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.penugasan-mengajar.destroy', $pm)" message="Hapus penugasan mengajar ini?" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$penugasanList" />
        @endif
    </x-card>
@endsection
