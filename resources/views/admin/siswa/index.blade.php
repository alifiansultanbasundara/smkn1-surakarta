@extends('layouts.dashboard')

@section('title', 'Kelola Siswa')

@section('content')
    <x-page-header title="Data Siswa" subtitle="Kelola biodata siswa, akun login (NIS), dan riwayat penempatan kelas.">
        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Siswa
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.siswa.index')" placeholder="Cari nama, NIS, atau NISN..." :reset-url="route('admin.siswa.index')">
            <div class="col-6 col-md-2">
                <label for="kelas_id" class="form-label small text-muted mb-1">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $kelasId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="jurusan_id" class="form-label small text-muted mb-1">Jurusan</label>
                <select id="jurusan_id" name="jurusan_id" class="form-select">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusanList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $jurusanId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="status" class="form-label small text-muted mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(\App\Enums\StatusSiswa::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($siswaList->isEmpty())
            <x-empty-state icon="bi-people" title="Belum ada data siswa" description="Tambahkan siswa baru beserta penempatan kelasnya." :action-url="route('admin.siswa.create')" action-label="Tambah Siswa" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>NIS / NISN</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas &amp; Jurusan Saat Ini</th>
                        <th>Tahun Masuk</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaList as $siswa)
                        <tr>
                            <td>
                                <code>{{ $siswa->nis }}</code>
                                @if($siswa->nisn)
                                    <div class="small text-muted">{{ $siswa->nisn }}</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.siswa.show', $siswa) }}" class="fw-semibold text-decoration-none">{{ $siswa->nama_lengkap }}</a>
                                <div class="small text-muted">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                            </td>
                            <td class="small">
                                @if($siswa->riwayatKelasAktif?->kelas)
                                    <span class="fw-medium">{{ $siswa->riwayatKelasAktif->kelas->nama }}</span>
                                    <div class="text-muted">{{ $siswa->riwayatKelasAktif->kelas->jurusan?->singkatan }}</div>
                                @else
                                    <span class="badge rounded-pill badge-soft-warning">Belum ada kelas</span>
                                @endif
                            </td>
                            <td class="small">{{ $siswa->tahun_masuk }}</td>
                            <td><x-badge-status :status="$siswa->status" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.siswa.show', $siswa) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.siswa.destroy', $siswa)" :message="'Arsipkan siswa '.$siswa->nama_lengkap.' dan nonaktifkan akunnya?'" label="Arsipkan" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$siswaList" />
        @endif
    </x-card>
@endsection
