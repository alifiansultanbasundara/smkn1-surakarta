@extends('layouts.dashboard')

@section('title', 'Tabel Profil Sekolah')

@section('content')
    <x-page-header title="Tabel Informasi Profil Sekolah" subtitle="Baris dengan status Tampil akan muncul di halaman Profil Sekolah publik.">
        <a href="{{ route('admin.profil-sekolah.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Baris Profil
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.profil-sekolah.index')" placeholder="Cari label atau nilai..." :reset-url="route('admin.profil-sekolah.index')" />

        @if($profilList->isEmpty())
            <x-empty-state icon="bi-building" title="Belum ada baris informasi" description="Tambahkan baris informasi profil sekolah." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Urutan</th>
                        <th>Label Informasi</th>
                        <th>Nilai / Keterangan</th>
                        <th>Publikasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($profilList as $item)
                        <tr>
                            <td class="small">{{ $item->urutan }}</td>
                            <td class="fw-semibold">{{ $item->label }}</td>
                            <td>{{ $item->nilai }}</td>
                            <td><x-badge-status :status="$item->is_published" :label="$item->is_published ? 'Tampil' : 'Disembunyikan'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.profil-sekolah.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.profil-sekolah.destroy', $item)" :message="'Hapus baris '.$item->label.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$profilList" />
        @endif
    </x-card>
@endsection
