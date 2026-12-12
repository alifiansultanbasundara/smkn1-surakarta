@extends('layouts.dashboard')

@section('title', 'Anggota Ekstrakurikuler')

@section('content')
    <x-page-header :title="'Detail Ekskul: '.$ekstrakurikuler->nama" :subtitle="'Pembina: '.($ekstrakurikuler->pembina?->nama_lengkap ?? '-')">
        <a href="{{ route('admin.ekstrakurikuler.edit', $ekstrakurikuler) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card title="Anggota Disetujui ({{ $anggotaDisetujui->count() }})">
        @if($anggotaDisetujui->isEmpty())
            <x-empty-state icon="bi-people" title="Belum ada anggota disetujui" description="Pendaftaran siswa yang disetujui akan muncul di daftar ini." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas Saat Ini</th>
                        <th>Tahun Ajaran</th>
                        <th>Disetujui Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggotaDisetujui as $item)
                        <tr>
                            <td><code>{{ $item->siswa?->nis }}</code></td>
                            <td class="fw-semibold">{{ $item->siswa?->nama_lengkap }}</td>
                            <td>{{ $item->siswa?->riwayatKelasAktif?->kelas?->nama ?? '-' }}</td>
                            <td>{{ $item->tahunAjaran?->labelLengkap() ?? '-' }}</td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($item->diproses_pada, true) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        @endif
    </x-card>
@endsection
