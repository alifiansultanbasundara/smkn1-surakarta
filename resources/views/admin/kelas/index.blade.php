@extends('layouts.dashboard')

@section('title', 'Kelola Kelas')

@section('content')
    <x-page-header title="Data Kelas" subtitle="Kelola kelas, wali kelas, dan daftar anggota siswa.">
        <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kelas
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.kelas.index')" placeholder="Cari nama kelas..." :reset-url="route('admin.kelas.index')">
            <div class="col-12 col-md-3">
                <label for="jurusan_id" class="form-label small text-muted mb-1">Jurusan</label>
                <select id="jurusan_id" name="jurusan_id" class="form-select">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusanList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $jurusanId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($kelasList->isEmpty())
            <x-empty-state icon="bi-door-open" title="Belum ada kelas" description="Tambahkan rombongan belajar baru." :action-url="route('admin.kelas.create')" action-label="Tambah Kelas" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Tingkat / Jurusan</th>
                        <th>Tahun Ajaran</th>
                        <th>Wali Kelas</th>
                        <th>Siswa / Mapel</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelasList as $kelas)
                        <tr>
                            <td class="fw-semibold">{{ $kelas->nama }}</td>
                            <td class="small">Kelas {{ $kelas->tingkat }} &middot; {{ $kelas->jurusan?->singkatan }}</td>
                            <td class="small">{{ $kelas->tahunAjaran?->labelLengkap() }}</td>
                            <td class="small">{{ $kelas->waliKelas?->nama_lengkap ?? '-' }}</td>
                            <td class="small">{{ $kelas->riwayat_aktif_count }} siswa &middot; {{ $kelas->penugasan_mengajar_count }} mapel</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.kelas.show', $kelas) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.kelas.edit', $kelas) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.kelas.destroy', $kelas)" :message="'Hapus kelas '.$kelas->nama.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$kelasList" />
        @endif
    </x-card>
@endsection
