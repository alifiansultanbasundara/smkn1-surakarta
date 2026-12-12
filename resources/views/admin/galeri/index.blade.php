@extends('layouts.dashboard')

@section('title', 'Kelola Galeri')

@section('content')
    <x-page-header title="Galeri Foto &amp; Video" subtitle="Kelola dokumentasi multimedia halaman publik.">
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Item Galeri
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.galeri.index')" placeholder="Cari judul atau kategori..." :reset-url="route('admin.galeri.index')">
            <div class="col-12 col-md-3">
                <label for="tipe" class="form-label small text-muted mb-1">Tipe</label>
                <select id="tipe" name="tipe" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach(\App\Enums\TipeGaleri::cases() as $case)
                        <option value="{{ $case->value }}" @selected($tipe === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($galeriList->isEmpty())
            <x-empty-state icon="bi-images" title="Belum ada item galeri" description="Unggah foto kegiatan atau tautan video YouTube." :action-url="route('admin.galeri.create')" action-label="Tambah Item" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Pratinjau</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Urutan</th>
                        <th>Publikasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($galeriList as $item)
                        <tr>
                            <td style="width: 90px;">
                                @if($item->tipe === \App\Enums\TipeGaleri::Foto)
                                    <img src="{{ $item->file_path ? asset('storage/'.$item->file_path) : asset('images/placeholder/galeri.svg') }}" alt="{{ $item->judul }}" class="rounded" style="width: 72px; height: 48px; object-fit: cover;">
                                @else
                                    <span class="badge bg-danger"><i class="bi bi-youtube me-1" aria-hidden="true"></i>{{ $item->youtube_id }}</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->judul }}</td>
                            <td class="small">{{ $item->kategori ?? '-' }}</td>
                            <td><x-badge-status :status="$item->tipe" /></td>
                            <td class="small">{{ $item->urutan }}</td>
                            <td><x-badge-status :status="$item->is_published" :label="$item->is_published ? 'Tampil' : 'Tersembunyi'" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.galeri.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.galeri.destroy', $item)" :message="'Hapus item galeri '.$item->judul.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$galeriList" />
        @endif
    </x-card>
@endsection
