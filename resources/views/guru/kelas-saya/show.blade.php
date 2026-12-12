@extends('layouts.dashboard')

@section('title', $penugasan->kelas->nama.' - '.$penugasan->mataPelajaran->nama)

@section('content')
    <x-page-header
        :title="$penugasan->mataPelajaran->nama.' &mdash; '.$penugasan->kelas->nama"
        :subtitle="$penugasan->kelas->jurusan?->nama.' &middot; '.$penugasan->kelas->tahunAjaran?->labelLengkap()"
    >
        <a href="{{ route('guru.kelas-saya.index') }}" class="btn btn-outline-secondary">Semua Kelas Saya</a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <div class="row g-4">
        <div class="col-lg-8">
            <x-card title="Daftar Siswa Anggota Kelas ({{ $anggotaSiswa->count() }})" subtitle="Otomatis tersinkronisasi dari penempatan kelas Tata Usaha.">
                @if($anggotaSiswa->isEmpty())
                    <x-empty-state icon="bi-people" title="Belum ada siswa di kelas ini" description="Siswa yang ditempatkan Admin ke kelas ini akan muncul di sini." />
                @else
                    <x-table>
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>JK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($anggotaSiswa as $idx => $riwayat)
                                <tr>
                                    <td class="small">{{ $idx + 1 }}</td>
                                    <td><code>{{ $riwayat->siswa?->nis }}</code></td>
                                    <td class="fw-semibold">{{ $riwayat->siswa?->nama_lengkap }}</td>
                                    <td class="small">{{ $riwayat->siswa?->jenis_kelamin }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-table>
                @endif
            </x-card>
        </div>

        <div class="col-lg-4">
            <x-card title="Jadwal Mengajar Kelas Ini">
                @if($penugasan->jadwalPelajaran->isEmpty())
                    <p class="small text-muted mb-0">Jadwal belum diatur oleh Tata Usaha.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($penugasan->jadwalPelajaran as $jadwal)
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="fw-semibold">{{ $jadwal->hari->label() }}</span>
                                <span class="small">{{ $jadwal->rentangJam() }} ({{ $jadwal->ruang ?? '-' }})</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    </div>
@endsection
