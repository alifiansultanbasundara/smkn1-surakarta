@extends('layouts.dashboard')

@section('title', 'Jadwal Penugasan Mengajar')

@section('content')
    <x-page-header :title="$penugasan->mataPelajaran->nama.' &mdash; '.$penugasan->kelas->nama" :subtitle="'Guru Pengampu: '.$penugasan->pegawai->nama_lengkap">
        <a href="{{ route('admin.penugasan-mengajar.edit', $penugasan) }}" class="btn btn-outline-primary">Edit Penugasan</a>
        <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <x-card title="Tambah Slot Jadwal" subtitle="Sistem menolak bentrok jam pada guru atau kelas yang sama.">
                @php($hariOpts = collect(\App\Enums\HariSekolah::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all())
                <form method="POST" action="{{ route('admin.penugasan-mengajar.jadwal.store', $penugasan) }}" data-disable-on-submit>
                    @csrf
                    <x-form.select name="hari" label="Hari" :options="$hariOpts" required />
                    <div class="row g-2">
                        <div class="col-6">
                            <x-form.input name="jam_mulai" label="Jam Mulai" type="time" required />
                        </div>
                        <div class="col-6">
                            <x-form.input name="jam_selesai" label="Jam Selesai" type="time" required />
                        </div>
                    </div>
                    <x-form.input name="ruang" label="Ruang (Opsional)" placeholder="Contoh: R.101 / Lab TJKT" />
                    <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
                </form>
            </x-card>
        </div>

        <div class="col-lg-7">
            <x-card title="Slot Jadwal Terdaftar">
                @if($penugasan->jadwalPelajaran->isEmpty())
                    <x-empty-state icon="bi-clock" title="Belum ada jadwal" description="Tambahkan slot hari dan jam melalui form di samping." />
                @else
                    <x-table>
                        <thead class="table-light">
                            <tr>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Ruang</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penugasan->jadwalPelajaran as $jadwal)
                                <tr>
                                    <td class="fw-semibold">{{ $jadwal->hari->label() }}</td>
                                    <td>{{ $jadwal->rentangJam() }}</td>
                                    <td class="small">{{ $jadwal->ruang ?? '-' }}</td>
                                    <td class="text-end">
                                        <x-delete-button :action="route('admin.penugasan-mengajar.jadwal.destroy', [$penugasan, $jadwal])" message="Hapus slot jadwal ini?" />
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
