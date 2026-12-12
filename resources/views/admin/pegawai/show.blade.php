@extends('layouts.dashboard')

@section('title', 'Detail Pegawai')

@section('content')
    <x-page-header :title="$pegawai->nama_lengkap" :subtitle="'NIP: '.$pegawai->nip.' &middot; '.$pegawai->jabatan">
        @if($pegawai->user)
            <form method="POST" action="{{ route('admin.pegawai.reset-password', $pegawai) }}" class="d-inline" data-confirm="Setel ulang password login guru ini?">
                @csrf
                <button type="submit" class="btn btn-outline-warning">
                    <i class="bi bi-key me-1" aria-hidden="true"></i> Reset Password
                </button>
            </form>
        @endif
        <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <x-card title="Informasi Pegawai">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img
                        src="{{ $pegawai->foto ? asset('storage/'.$pegawai->foto) : asset('images/placeholder/foto-profil.svg') }}"
                        alt="Foto {{ $pegawai->nama_lengkap }}"
                        class="rounded-circle object-fit-cover"
                        width="72"
                        height="72"
                    >
                    <div>
                        <div class="fw-bold">{{ $pegawai->nama_lengkap }}</div>
                        <div class="d-flex gap-2 mt-1">
                            <x-badge-status :status="$pegawai->tipe" />
                            <x-badge-status :status="$pegawai->status_aktif" />
                        </div>
                    </div>
                </div>
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted">NIP</dt><dd class="col-8"><code>{{ $pegawai->nip }}</code></dd>
                    <dt class="col-4 text-muted">Jabatan</dt><dd class="col-8">{{ $pegawai->jabatan }}</dd>
                    <dt class="col-4 text-muted">Jenis Kelamin</dt><dd class="col-8">{{ $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                    <dt class="col-4 text-muted">No. HP</dt><dd class="col-8">{{ $pegawai->no_hp ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Email</dt><dd class="col-8">{{ $pegawai->email ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Akun Login</dt><dd class="col-8">{{ $pegawai->user ? $pegawai->user->username : 'Tidak ada (karyawan)' }}</dd>
                </dl>
            </x-card>
        </div>

        <div class="col-lg-7">
            <x-card title="Penugasan Mengajar (Mata Pelajaran &amp; Kelas Diampu)">
                @if($pegawai->penugasanMengajar->isEmpty())
                    <p class="small text-muted mb-0">Belum ada penugasan mengajar.</p>
                @else
                    <x-table>
                        <thead class="table-light">
                            <tr>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pegawai->penugasanMengajar as $pm)
                                <tr>
                                    <td class="fw-semibold">{{ $pm->mataPelajaran?->nama }}</td>
                                    <td>{{ $pm->kelas?->nama }}</td>
                                    <td class="small">{{ $pm->kelas?->jurusan?->singkatan }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.penugasan-mengajar.show', $pm) }}" class="btn btn-sm btn-outline-secondary">Jadwal</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-table>
                @endif
            </x-card>
        </div>
    </div>
@endsection
