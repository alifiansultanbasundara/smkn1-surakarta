@extends('layouts.dashboard')

@section('title', 'Biodata Diri')

@section('content')
    <x-page-header title="Biodata Diri" subtitle="Data identitas dan riwayat kelas Anda. Hubungi Tata Usaha bila ada perubahan data resmi." />

    <div class="row g-4">
        <div class="col-lg-5">
            <x-card title="Identitas Peserta Didik">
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
                    <dt class="col-4 text-muted">Tahun Masuk</dt><dd class="col-8">{{ $siswa->tahun_masuk }}</dd>
                    <dt class="col-4 text-muted">Alamat</dt><dd class="col-8">{{ $siswa->alamat ?? '-' }}</dd>
                </dl>
            </x-card>
        </div>

        <div class="col-lg-7">
            <x-card title="Riwayat Kelas &amp; Jurusan">
                @if($siswa->riwayatKelas->isEmpty())
                    <x-empty-state icon="bi-door-open" title="Belum ada riwayat kelas" description="Anda belum ditempatkan di kelas, hubungi Tata Usaha." />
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
                                <tr class="{{ $r->is_current ? 'table-primary' : '' }}">
                                    <td class="small">{{ $r->tahunAjaran?->labelLengkap() }}</td>
                                    <td class="fw-semibold">{{ $r->kelas?->nama }}</td>
                                    <td class="small">{{ $r->kelas?->jurusan?->nama }}</td>
                                    <td class="small">
                                        {{ \App\Support\Helpers::tanggalIndonesia($r->tanggal_mulai) }}
                                        &ndash;
                                        {{ $r->tanggal_selesai ? \App\Support\Helpers::tanggalIndonesia($r->tanggal_selesai) : 'Sekarang' }}
                                    </td>
                                    <td><x-badge-status :status="$r->is_current" :label="$r->is_current ? 'Aktif' : 'Selesai'" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-table>
                @endif
            </x-card>
        </div>
    </div>
@endsection
