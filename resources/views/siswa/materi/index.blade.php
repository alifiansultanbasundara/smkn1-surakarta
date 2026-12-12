@extends('layouts.dashboard')

@section('title', 'Materi Pembelajaran')

@section('content')
    <x-page-header title="Materi Pembelajaran" subtitle="Materi ajar yang dibagikan guru untuk kelas Anda." />

    @if(! $kelasAktif)
        <div class="alert alert-warning">
            Anda belum ditempatkan di kelas, hubungi Tata Usaha.
        </div>
    @else
        <x-card>
            <x-search-bar :action="route('siswa.materi.index')" placeholder="Cari judul materi..." :reset-url="route('siswa.materi.index')">
                <div class="col-12 col-md-4">
                    <label for="mata_pelajaran_id" class="form-label small text-muted mb-1">Mata Pelajaran</label>
                    <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="form-select">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($mapelList as $id => $nama)
                            <option value="{{ $id }}" @selected((string) $mapelId === (string) $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
            </x-search-bar>

            @if($materiList->isEmpty())
                <x-empty-state icon="bi-journal-text" title="Belum ada materi" description="Materi pembelajaran yang dipublikasikan guru akan tampil di sini." />
            @else
                <x-table>
                    <thead class="table-light">
                        <tr>
                            <th>Judul Materi</th>
                            <th>Mata Pelajaran &amp; Guru</th>
                            <th>Tipe</th>
                            <th class="text-end">Akses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materiList as $materi)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $materi->judul }}</div>
                                    @if($materi->deskripsi)
                                        <div class="small text-muted">{{ $materi->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="small">
                                    <div class="fw-medium">{{ $materi->penugasanMengajar?->mataPelajaran?->nama }}</div>
                                    <div class="text-muted">{{ $materi->penugasanMengajar?->pegawai?->nama_lengkap }}</div>
                                </td>
                                <td><x-badge-status :status="$materi->tipe" /></td>
                                <td class="text-end">
                                    @if($materi->tipe === \App\Enums\TipeMateri::File && $materi->file_path)
                                        <a href="{{ route('berkas.materi', $materi) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-download me-1" aria-hidden="true"></i> Unduh
                                        </a>
                                    @elseif($materi->url)
                                        <a href="{{ $materi->url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                            Buka Tautan <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>

                <x-pagination-info :paginator="$materiList" />
            @endif
        </x-card>
    @endif
@endsection
