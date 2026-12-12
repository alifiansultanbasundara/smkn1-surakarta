@extends('layouts.dashboard')

@section('title', 'Tugas Praktik')

@section('content')
    <x-page-header :title="'Tugas Praktik: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.tugas.create', $penugasan) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Buat Tugas
        </a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <x-card>
        <x-search-bar :action="route('guru.tugas.index', $penugasan)" placeholder="Cari judul tugas..." :reset-url="route('guru.tugas.index', $penugasan)" />

        @if($tugasList->isEmpty())
            <x-empty-state icon="bi-clipboard-check" title="Belum ada tugas praktik" description="Buat tugas untuk dikumpulkan siswa kelas ini." :action-url="route('guru.tugas.create', $penugasan)" action-label="Buat Tugas" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Judul Tugas</th>
                        <th>Jenis Pengumpulan</th>
                        <th>Batas Waktu</th>
                        <th>Ringkasan Pengumpulan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tugasList as $tugas)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('guru.tugas.show', [$penugasan, $tugas]) }}" class="text-decoration-none">{{ $tugas->judul }}</a>
                            </td>
                            <td><x-badge-status :status="$tugas->tipe_pengumpulan" /></td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($tugas->batas_waktu, true) }}</td>
                            <td class="small">
                                <div>{{ $tugas->pengumpulan_count }} / {{ $totalSiswa }} mengumpulkan</div>
                                <div class="text-muted">
                                    Terlambat: {{ $tugas->terlambat_count }} &middot; Belum dinilai: {{ $tugas->belum_dinilai_count }}
                                </div>
                            </td>
                            <td><x-badge-status :status="$tugas->is_published" :label="$tugas->is_published ? 'Terbit' : 'Draft'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('guru.tugas.show', [$penugasan, $tugas]) }}" class="btn btn-outline-secondary btn-sm">Pengumpulan</a>
                                <a href="{{ route('guru.tugas.edit', [$penugasan, $tugas]) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('guru.tugas.destroy', [$penugasan, $tugas])" :message="'Hapus tugas '.$tugas->judul.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$tugasList" />
        @endif
    </x-card>
@endsection
