@extends('layouts.dashboard')

@section('title', 'Kelola Berita')

@section('content')
    <x-page-header title="Berita Kegiatan" subtitle="Kelola berita yang tampil di halaman publik.">
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Berita
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.berita.index')" placeholder="Cari judul berita..." :reset-url="route('admin.berita.index')">
            <div class="col-12 col-md-3">
                <label for="status" class="form-label small text-muted mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(\App\Enums\StatusBerita::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($beritaList->isEmpty())
            <x-empty-state icon="bi-newspaper" title="Belum ada berita" description="Tambahkan berita kegiatan sekolah untuk ditampilkan di situs publik." :action-url="route('admin.berita.create')" action-label="Tambah Berita" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th>Penulis</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beritaList as $berita)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $berita->judul }}</div>
                                <div class="small text-muted">{{ $berita->slug }}</div>
                            </td>
                            <td><x-badge-status :status="$berita->status" /></td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($berita->terbit_pada) }}</td>
                            <td class="small">{{ $berita->penulis?->name ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                @if($berita->status === \App\Enums\StatusBerita::Terbit)
                                    <a href="{{ route('public.berita.show', $berita->slug) }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="Lihat di publik" aria-label="Lihat berita di publik">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.berita.destroy', $berita)" :message="'Hapus berita '.$berita->judul.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$beritaList" />
        @endif
    </x-card>
@endsection
