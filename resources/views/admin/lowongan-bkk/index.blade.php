@extends('layouts.dashboard')

@section('title', 'Lowongan BKK')

@section('content')
    <x-page-header title="Lowongan BKK" subtitle="Kelola lowongan magang/PKL dan lowongan kerja dari mitra.">
        <a href="{{ route('admin.lowongan-bkk.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Lowongan
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.lowongan-bkk.index')" placeholder="Cari judul atau lokasi..." :reset-url="route('admin.lowongan-bkk.index')">
            <div class="col-12 col-md-2">
                <label for="tipe" class="form-label small text-muted mb-1">Tipe</label>
                <select id="tipe" name="tipe" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach(\App\Enums\TipeLowongan::cases() as $case)
                        <option value="{{ $case->value }}" @selected($tipe === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label for="status" class="form-label small text-muted mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(\App\Enums\StatusLowongan::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($lowonganList->isEmpty())
            <x-empty-state icon="bi-megaphone" title="Belum ada lowongan BKK" description="Tambahkan lowongan PKL atau kerja untuk siswa dan alumni." :action-url="route('admin.lowongan-bkk.create')" action-label="Tambah Lowongan" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Judul Lowongan</th>
                        <th>Mitra / Jurusan</th>
                        <th>Tipe</th>
                        <th>Batas Pendaftaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowonganList as $lowongan)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $lowongan->judul }}</div>
                                <div class="small text-muted">{{ $lowongan->lokasi ?? '-' }}</div>
                            </td>
                            <td class="small">
                                <div>{{ $lowongan->mitraIndustri?->nama ?? '-' }}</div>
                                <div class="text-muted">{{ $lowongan->jurusan?->singkatan ?? 'Semua Jurusan' }}</div>
                            </td>
                            <td><x-badge-status :status="$lowongan->tipe" /></td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($lowongan->batas_pendaftaran) }}</td>
                            <td><x-badge-status :status="$lowongan->statusEfektif()" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.lowongan-bkk.edit', $lowongan) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.lowongan-bkk.destroy', $lowongan)" :message="'Hapus lowongan '.$lowongan->judul.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$lowonganList" />
        @endif
    </x-card>
@endsection
