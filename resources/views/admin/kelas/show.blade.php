@extends('layouts.dashboard')

@section('title', 'Detail Kelas '.$kelas->nama)

@section('content')
    <x-page-header :title="'Kelas: '.$kelas->nama" :subtitle="$kelas->jurusan?->nama.' &middot; '.$kelas->tahunAjaran?->labelLengkap()">
        <a href="{{ route('admin.kelas.edit', $kelas) }}" class="btn btn-outline-primary">Edit Kelas</a>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-7">
            <x-card title="Anggota Siswa Aktif ({{ $kelas->riwayatAktif->count() }})">
                @if($kelas->riwayatAktif->isEmpty())
                    <x-empty-state icon="bi-people" title="Belum ada siswa di kelas ini" description="Tambahkan siswa menggunakan form di samping." />
                @else
                    <x-table>
                        <thead class="table-light">
                            <tr>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>JK</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->riwayatAktif as $riwayat)
                                <tr>
                                    <td><code>{{ $riwayat->siswa?->nis }}</code></td>
                                    <td>
                                        @if($riwayat->siswa)
                                            <a href="{{ route('admin.siswa.show', $riwayat->siswa) }}" class="fw-semibold text-decoration-none">
                                                {{ $riwayat->siswa->nama_lengkap }}
                                            </a>
                                        @endif
                                    </td>
                                    <td class="small">{{ $riwayat->siswa?->jenis_kelamin }}</td>
                                    <td>
                                        @if($riwayat->siswa)
                                            <x-badge-status :status="$riwayat->siswa->status" />
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-table>
                @endif
            </x-card>
        </div>

        <div class="col-lg-5 d-grid gap-4 align-content-start">
            <x-card title="Tambah / Pindahkan Siswa ke Kelas Ini">
                @if(empty($siswaTersedia))
                    <p class="small text-muted mb-0">Semua siswa aktif sudah berada di kelas ini.</p>
                @else
                    <form method="POST" action="{{ route('admin.kelas.tambah-siswa', $kelas) }}" data-disable-on-submit>
                        @csrf
                        <x-form.select name="siswa_id" label="Pilih Siswa Aktif" :options="$siswaTersedia" required />
                        <button type="submit" class="btn btn-primary btn-sm">Tempatkan di Kelas Ini</button>
                    </form>
                @endif
            </x-card>

            <x-card title="Mata Pelajaran &amp; Guru Pengampu">
                @if($kelas->penugasanMengajar->isEmpty())
                    <p class="small text-muted mb-0">Belum ada penugasan mengajar untuk kelas ini.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($kelas->penugasanMengajar as $pm)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $pm->mataPelajaran?->nama }}</div>
                                    <div class="small text-muted">{{ $pm->pegawai?->nama_lengkap }}</div>
                                </div>
                                <a href="{{ route('admin.penugasan-mengajar.show', $pm) }}" class="btn btn-sm btn-outline-secondary">Jadwal</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    </div>
@endsection
