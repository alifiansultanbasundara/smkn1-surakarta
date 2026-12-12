@extends('layouts.dashboard')

@section('title', 'Kompetensi Keahlian')

@section('content')
    <x-page-header title="Kompetensi Keahlian (Jurusan)" subtitle="Kelola program keahlian sekolah. Jurusan yang dipublikasikan tampil di halaman publik.">
        <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Jurusan
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.jurusan.index')" placeholder="Cari kode, nama, atau singkatan..." :reset-url="route('admin.jurusan.index')" />

        @if($jurusanList->isEmpty())
            <x-empty-state icon="bi-diagram-3" title="Belum ada kompetensi keahlian" description="Tambahkan program keahlian baru." :action-url="route('admin.jurusan.create')" action-label="Tambah Jurusan" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Singkatan</th>
                        <th>Kelas / Mapel</th>
                        <th>Publikasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jurusanList as $jurusan)
                        <tr>
                            <td><code>{{ $jurusan->kode }}</code></td>
                            <td class="fw-semibold">{{ $jurusan->nama }}</td>
                            <td><span class="badge bg-primary">{{ $jurusan->singkatan }}</span></td>
                            <td class="small text-muted">{{ $jurusan->kelas_count }} kelas &middot; {{ $jurusan->mata_pelajaran_count }} mapel</td>
                            <td><x-badge-status :status="$jurusan->is_published" :label="$jurusan->is_published ? 'Tampil' : 'Tersembunyi'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.jurusan.edit', $jurusan) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.jurusan.destroy', $jurusan)" :message="'Hapus jurusan '.$jurusan->nama.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$jurusanList" />
        @endif
    </x-card>
@endsection
