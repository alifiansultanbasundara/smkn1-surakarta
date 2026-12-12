@extends('layouts.dashboard')

@section('title', 'Materi Pembelajaran')

@section('content')
    <x-page-header :title="'Materi: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.materi.create', $penugasan) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Materi
        </a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <x-card>
        <x-search-bar :action="route('guru.materi.index', $penugasan)" placeholder="Cari judul materi..." :reset-url="route('guru.materi.index', $penugasan)" />

        @if($materiList->isEmpty())
            <x-empty-state icon="bi-journal-text" title="Belum ada materi" description="Unggah modul ajar atau tambahkan tautan pembelajaran." :action-url="route('guru.materi.create', $penugasan)" action-label="Tambah Materi" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Judul Materi</th>
                        <th>Tipe</th>
                        <th>Berkas / Tautan</th>
                        <th>Publikasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materiList as $materi)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $materi->judul }}</div>
                                @if($materi->deskripsi)
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($materi->deskripsi, 80) }}</div>
                                @endif
                            </td>
                            <td><x-badge-status :status="$materi->tipe" /></td>
                            <td class="small">
                                @if($materi->tipe === \App\Enums\TipeMateri::File && $materi->file_path)
                                    <a href="{{ route('berkas.materi', $materi) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download me-1" aria-hidden="true"></i>{{ $materi->file_nama_asli }}
                                    </a>
                                @elseif($materi->url)
                                    <a href="{{ $materi->url }}" target="_blank" rel="noopener noreferrer" class="small">Buka Tautan <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                                @else
                                    -
                                @endif
                            </td>
                            <td><x-badge-status :status="$materi->is_published" :label="$materi->is_published ? 'Terbit' : 'Draft'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('guru.materi.edit', [$penugasan, $materi]) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('guru.materi.destroy', [$penugasan, $materi])" :message="'Hapus materi '.$materi->judul.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$materiList" />
        @endif
    </x-card>
@endsection
