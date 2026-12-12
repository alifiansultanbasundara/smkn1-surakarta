@extends('layouts.public')

@section('title', 'BKK & Mitra Industri')
@section('meta_description', 'Informasi lowongan kerja, magang PKL, dan daftar mitra industri (DUDI) SMK N 1 Surakarta.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">BKK &amp; Mitra Industri (DUDI)</h1>
            <p class="text-white-50 mb-0">Informasi lowongan magang PKL, lowongan kerja alumni, dan jejaring mitra industri.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <ul class="nav nav-tabs mb-4" id="bkkTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-lowongan" data-bs-toggle="tab" data-bs-target="#pane-lowongan" type="button" role="tab" aria-controls="pane-lowongan" aria-selected="true">
                        <i class="bi bi-megaphone me-1" aria-hidden="true"></i> Lowongan Kerja &amp; PKL ({{ $lowonganList->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-mitra" data-bs-toggle="tab" data-bs-target="#pane-mitra" type="button" role="tab" aria-controls="pane-mitra" aria-selected="false">
                        <i class="bi bi-building me-1" aria-hidden="true"></i> Mitra Industri ({{ $mitraList->count() }})
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- Tab Lowongan --}}
                <div class="tab-pane fade show active" id="pane-lowongan" role="tabpanel" aria-labelledby="tab-lowongan">
                    <x-search-bar :action="route('public.bkk')" placeholder="Cari judul atau lokasi..." :reset-url="route('public.bkk')">
                        <div class="col-12 col-md-3">
                            <label for="filter-tipe" class="form-label small text-muted mb-1">Jenis Lowongan</label>
                            <select id="filter-tipe" name="tipe" class="form-select">
                                <option value="">Semua Jenis</option>
                                @foreach(\App\Enums\TipeLowongan::cases() as $case)
                                    <option value="{{ $case->value }}" @selected($tipe === $case->value)>{{ $case->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </x-search-bar>

                    @if($lowonganList->isEmpty())
                        <x-empty-state icon="bi-briefcase" title="Belum ada lowongan sesuai filter" description="Silakan ubah filter pencarian atau pantau pembaruan berikutnya." />
                    @else
                        <div class="row g-3">
                            @foreach($lowonganList as $lowongan)
                                @php
                                    $statusEfektif = $lowongan->statusEfektif();
                                    $kontak = \App\Support\Helpers::formatKontakAtauLink($lowongan->kontak_atau_link);
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="card card-elevated h-100">
                                        <div class="card-body d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <x-badge-status :status="$lowongan->tipe" />
                                                <x-badge-status :status="$statusEfektif" />
                                            </div>
                                            <h2 class="h5 fw-bold mb-1">{{ $lowongan->judul }}</h2>
                                            <div class="small text-brand fw-medium mb-2">{{ $lowongan->mitraIndustri?->nama ?? 'Mitra Industri' }}</div>
                                            <ul class="list-unstyled small text-muted mb-3 d-grid gap-1">
                                                <li><i class="bi bi-diagram-3 me-1" aria-hidden="true"></i>Jurusan: {{ $lowongan->jurusan?->singkatan ?? 'Semua Jurusan' }}</li>
                                                <li><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Lokasi: {{ $lowongan->lokasi ?? '-' }}</li>
                                                <li><i class="bi bi-calendar-event me-1" aria-hidden="true"></i>Batas: {{ \App\Support\Helpers::tanggalIndonesia($lowongan->batas_pendaftaran) }}</li>
                                            </ul>
                                            <button type="button" class="btn btn-outline-primary btn-sm mt-auto align-self-start" data-bs-toggle="modal" data-bs-target="#modalLowongan{{ $lowongan->id }}">
                                                Detail Lowongan
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalLowongan{{ $lowongan->id }}" tabindex="-1" aria-labelledby="modalLowonganLabel{{ $lowongan->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h3 class="modal-title h5 fw-bold" id="modalLowonganLabel{{ $lowongan->id }}">{{ $lowongan->judul }}</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="d-flex gap-2 mb-3">
                                                    <x-badge-status :status="$lowongan->tipe" />
                                                    <x-badge-status :status="$statusEfektif" />
                                                </div>
                                                <p class="mb-2"><strong>Mitra:</strong> {{ $lowongan->mitraIndustri?->nama ?? '-' }}</p>
                                                <p class="mb-2"><strong>Lokasi:</strong> {{ $lowongan->lokasi ?? '-' }}</p>
                                                <p class="mb-3"><strong>Batas Pendaftaran:</strong> {{ \App\Support\Helpers::tanggalIndonesia($lowongan->batas_pendaftaran) }}</p>

                                                <h4 class="h6 fw-bold">Deskripsi</h4>
                                                <p class="text-muted">{{ $lowongan->deskripsi }}</p>

                                                @if($lowongan->kualifikasi)
                                                    <h4 class="h6 fw-bold">Kualifikasi</h4>
                                                    <ul class="text-muted">
                                                        @foreach(\App\Support\Helpers::pecahBaris($lowongan->kualifikasi) as $kual)
                                                            <li>{{ $kual }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif

                                                @if($statusEfektif === \App\Enums\StatusLowongan::Buka)
                                                    <div class="alert alert-light border mt-3 mb-0">
                                                        <strong>Cara Melamar / Kontak:</strong>
                                                        @if($kontak['type'] === 'url')
                                                            <a href="{{ $kontak['href'] }}" target="_blank" rel="noopener noreferrer">{{ $kontak['label'] }}</a>
                                                        @elseif($kontak['type'] === 'email')
                                                            <a href="{{ $kontak['href'] }}">{{ $kontak['label'] }}</a>
                                                        @else
                                                            <span>{{ $kontak['label'] }}</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="alert alert-secondary mt-3 mb-0">
                                                        Pendaftaran untuk lowongan ini sudah ditutup.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Tab Mitra Industri --}}
                <div class="tab-pane fade" id="pane-mitra" role="tabpanel" aria-labelledby="tab-mitra">
                    @if($mitraList->isEmpty())
                        <x-empty-state icon="bi-building" title="Belum ada mitra industri" description="Daftar mitra DUDI sekolah akan tampil di sini." />
                    @else
                        <div class="row g-3">
                            @foreach($mitraList as $mitra)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card card-elevated h-100">
                                        <div class="card-body d-flex flex-column">
                                            <div class="mb-3 text-center bg-light rounded-3 p-2">
                                                <img
                                                    src="{{ $mitra->logo ? asset('storage/'.$mitra->logo) : asset('images/placeholder/mitra.svg') }}"
                                                    alt="Logo {{ $mitra->nama }}"
                                                    loading="lazy"
                                                    style="max-height: 90px; object-fit: contain;"
                                                >
                                            </div>
                                            <h2 class="h6 fw-bold mb-1">{{ $mitra->nama }}</h2>
                                            <div class="small text-brand mb-2">{{ $mitra->bidang ?? 'Mitra Industri' }}</div>
                                            <p class="small text-muted flex-grow-1">{{ $mitra->deskripsi }}</p>
                                            @if($mitra->alamat)
                                                <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $mitra->alamat }}</div>
                                            @endif
                                            @if($mitra->website && preg_match('#^https?://#i', $mitra->website))
                                                <a href="{{ $mitra->website }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none">
                                                    Kunjungi Situs <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
