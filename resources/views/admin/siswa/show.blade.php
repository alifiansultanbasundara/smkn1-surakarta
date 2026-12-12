@extends('layouts.dashboard')

@section('title', 'Detail Siswa')

@section('content')
    <x-page-header :title="$siswa->nama_lengkap" :subtitle="'NIS: '.$siswa->nis.' &middot; Tahun Masuk '.$siswa->tahun_masuk">
        <form method="POST" action="{{ route('admin.siswa.reset-password', $siswa) }}" class="d-inline" data-confirm="Setel ulang password login siswa ini?">
            @csrf
            <button type="submit" class="btn btn-outline-warning">
                <i class="bi bi-key me-1" aria-hidden="true"></i> Reset Password
            </button>
        </form>
        <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-outline-primary">Edit Biodata</a>
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <x-card title="Biodata Siswa">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img
                        src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('images/placeholder/foto-profil.svg') }}"
                        alt="Foto {{ $siswa->nama_lengkap }}"
                        class="rounded-circle object-fit-cover"
                        width="72"
                        height="72"
                    >
                    <div>
                        <div class="fw-bold">{{ $siswa->nama_lengkap }}</div>
                        <x-badge-status :status="$siswa->status" />
                    </div>
                </div>

                <dl class="row small mb-0">
                    <dt class="col-4 text-muted">NIS</dt><dd class="col-8"><code>{{ $siswa->nis }}</code></dd>
                    <dt class="col-4 text-muted">NISN</dt><dd class="col-8">{{ $siswa->nisn ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Jenis Kelamin</dt><dd class="col-8">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                    <dt class="col-4 text-muted">TTL</dt><dd class="col-8">{{ $siswa->tempat_lahir ?? '-' }}, {{ \App\Support\Helpers::tanggalIndonesia($siswa->tanggal_lahir) }}</dd>
                    <dt class="col-4 text-muted">No. HP</dt><dd class="col-8">{{ $siswa->no_hp ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Nama Wali</dt><dd class="col-8">{{ $siswa->nama_wali ?? '-' }}</dd>
                    <dt class="col-4 text-muted">Alamat</dt><dd class="col-8">{{ $siswa->alamat ?? '-' }}</dd>
                </dl>
            </x-card>
        </div>

        <div class="col-lg-7 d-grid gap-4 align-content-start">
            <x-card title="Pindah / Naik Kelas">
                <form method="POST" action="{{ route('admin.siswa.pindah-kelas', $siswa) }}" class="row g-2 align-items-end" data-disable-on-submit>
                    @csrf
                    <div class="col-md-6">
                        <x-form.select name="kelas_id" label="Kelas Tujuan" :options="$kelasList" :selected="$siswa->riwayatKelasAktif?->kelas_id" required />
                    </div>
                    <div class="col-md-4">
                        <x-form.input name="tanggal_mulai" label="Tanggal Mulai" type="date" :value="date('Y-m-d')" />
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </div>
                </form>
            </x-card>

            <x-card title="Riwayat Kelas &amp; Jurusan">
                @if($siswa->riwayatKelas->isEmpty())
                    <p class="small text-muted mb-0">Belum ada riwayat kelas.</p>
                @else
                    <x-table>
                        <thead class="table-light">
                            <tr>
                                <th>Tahun Ajaran</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Periode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswa->riwayatKelas as $r)
                                <tr>
                                    <td class="small">{{ $r->tahunAjaran?->labelLengkap() }}</td>
                                    <td class="fw-semibold">{{ $r->kelas?->nama }}</td>
                                    <td class="small">{{ $r->kelas?->jurusan?->singkatan }}</td>
                                    <td class="small">
                                        {{ \App\Support\Helpers::tanggalIndonesia($r->tanggal_mulai) }}
                                        &ndash;
                                        {{ $r->tanggal_selesai ? \App\Support\Helpers::tanggalIndonesia($r->tanggal_selesai) : 'Sekarang' }}
                                    </td>
                                    <td>
                                        <x-badge-status :status="$r->is_current" :label="$r->is_current ? 'Aktif' : 'Selesai'" />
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
