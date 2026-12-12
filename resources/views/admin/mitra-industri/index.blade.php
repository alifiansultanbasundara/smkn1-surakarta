@extends('layouts.dashboard')

@section('title', 'Mitra Industri (DUDI)')

@section('content')
    <x-page-header title="Mitra Industri (DUDI)" subtitle="Kelola daftar perusahaan mitra PKL dan penyerapan lulusan.">
        <a href="{{ route('admin.mitra-industri.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Mitra
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.mitra-industri.index')" placeholder="Cari nama mitra atau bidang..." :reset-url="route('admin.mitra-industri.index')" />

        @if($mitraList->isEmpty())
            <x-empty-state icon="bi-building" title="Belum ada mitra industri" description="Tambahkan mitra dunia usaha/industri." :action-url="route('admin.mitra-industri.create')" action-label="Tambah Mitra" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Nama Mitra</th>
                        <th>Bidang</th>
                        <th>Lowongan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mitraList as $mitra)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $mitra->nama }}</div>
                                <div class="small text-muted">{{ $mitra->alamat ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $mitra->bidang ?? '-' }}</td>
                            <td class="small">{{ $mitra->lowongan_bkk_count }} lowongan</td>
                            <td><x-badge-status :status="$mitra->is_active" :label="$mitra->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.mitra-industri.edit', $mitra) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.mitra-industri.destroy', $mitra)" :message="'Hapus mitra '.$mitra->nama.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$mitraList" />
        @endif
    </x-card>
@endsection
