@extends('layouts.dashboard')

@section('title', 'Kelola Ekstrakurikuler')

@section('content')
    <x-page-header title="Ekstrakurikuler" subtitle="Kelola daftar ekstrakurikuler, pembina, jadwal, dan kuota.">
        <a href="{{ route('admin.ekstrakurikuler.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Ekskul
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.ekstrakurikuler.index')" placeholder="Cari nama ekstrakurikuler..." :reset-url="route('admin.ekstrakurikuler.index')" />

        @if($ekskulList->isEmpty())
            <x-empty-state icon="bi-trophy" title="Belum ada ekstrakurikuler" description="Tambahkan kegiatan ekstrakurikuler sekolah." :action-url="route('admin.ekstrakurikuler.create')" action-label="Tambah Ekskul" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Pembina</th>
                        <th>Jadwal &amp; Tempat</th>
                        <th>Anggota / Kuota</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ekskulList as $ekskul)
                        <tr>
                            <td class="fw-semibold">{{ $ekskul->nama }}</td>
                            <td class="small">{{ $ekskul->pembina?->nama_lengkap ?? '-' }}</td>
                            <td class="small">
                                <div>{{ $ekskul->jadwal ?? '-' }}</div>
                                <div class="text-muted">{{ $ekskul->tempat ?? '-' }}</div>
                            </td>
                            <td class="small">
                                {{ $ekskul->anggota_disetujui_count }} / {{ $ekskul->kuota ?? 'Tanpa batas' }}
                            </td>
                            <td><x-badge-status :status="$ekskul->is_active" :label="$ekskul->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.ekstrakurikuler.show', $ekskul) }}" class="btn btn-outline-secondary btn-sm">Anggota</a>
                                <a href="{{ route('admin.ekstrakurikuler.edit', $ekskul) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.ekstrakurikuler.destroy', $ekskul)" :message="'Hapus ekstrakurikuler '.$ekskul->nama.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$ekskulList" />
        @endif
    </x-card>
@endsection
