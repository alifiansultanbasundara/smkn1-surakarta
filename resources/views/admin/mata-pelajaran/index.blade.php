@extends('layouts.dashboard')

@section('title', 'Mata Pelajaran')

@section('content')
    <x-page-header title="Mata Pelajaran" subtitle="Kelola mata pelajaran umum dan kejuruan.">
        <a href="{{ route('admin.mata-pelajaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Mapel
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.mata-pelajaran.index')" placeholder="Cari kode atau nama mapel..." :reset-url="route('admin.mata-pelajaran.index')">
            <div class="col-12 col-md-3">
                <label for="kelompok" class="form-label small text-muted mb-1">Kelompok</label>
                <select id="kelompok" name="kelompok" class="form-select">
                    <option value="">Semua Kelompok</option>
                    @foreach(\App\Enums\KelompokMapel::cases() as $case)
                        <option value="{{ $case->value }}" @selected($kelompok === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($mapelList->isEmpty())
            <x-empty-state icon="bi-book" title="Belum ada mata pelajaran" description="Tambahkan mata pelajaran baru." :action-url="route('admin.mata-pelajaran.create')" action-label="Tambah Mapel" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Kelompok</th>
                        <th>Jurusan (Kejuruan)</th>
                        <th>Penugasan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mapelList as $mapel)
                        <tr>
                            <td><code>{{ $mapel->kode }}</code></td>
                            <td class="fw-semibold">{{ $mapel->nama }}</td>
                            <td><x-badge-status :status="$mapel->kelompok" /></td>
                            <td class="small">{{ $mapel->jurusan?->singkatan ?? '-' }}</td>
                            <td class="small">{{ $mapel->penugasan_mengajar_count }} kelas</td>
                            <td><x-badge-status :status="$mapel->is_active" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.mata-pelajaran.edit', $mapel) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.mata-pelajaran.destroy', $mapel)" :message="'Hapus mata pelajaran '.$mapel->nama.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$mapelList" />
        @endif
    </x-card>
@endsection
