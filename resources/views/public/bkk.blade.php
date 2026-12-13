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
            {{-- 1. Grid Mitra Industri di Bagian Atas --}}
            <div class="mb-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
                    <div>
                        <span class="badge rounded-pill badge-soft-primary mb-2">Jejaring DUDI</span>
                        <h2 class="h4 fw-bold text-brand mb-1">Mitra Industri ({{ $mitraList->count() }})</h2>
                        <p class="small text-muted mb-0">Perusahaan dan instansi mitra penyaluran PKL serta lulusan SMK N 1 Surakarta.</p>
                    </div>
                </div>

                @if($mitraList->isEmpty())
                    <x-empty-state icon="bi-building" title="Belum ada mitra industri" description="Daftar mitra DUDI sekolah akan tampil di sini." />
                @else
                    <div class="row g-3">
                        @foreach($mitraList as $mitra)
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card card-elevated card-hover-accent h-100">
                                    <div class="card-body p-3 d-flex flex-column text-center">
                                        <div class="mitra-logo-box mb-2">
                                            <img
                                                src="{{ $mitra->logo ? asset('storage/'.$mitra->logo) : asset('images/placeholder/mitra.svg') }}"
                                                alt="Logo {{ $mitra->nama }}"
                                                loading="lazy"
                                            >
                                        </div>
                                        <h3 class="small fw-bold text-dark mb-1">{{ $mitra->nama }}</h3>
                                        <div class="text-muted mb-2" style="font-size: 0.78rem;">{{ $mitra->bidang ?? 'Mitra Industri' }}</div>
                                        @if($mitra->alamat)
                                            <div class="text-muted mt-auto" style="font-size: 0.75rem;">
                                                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $mitra->alamat }}
                                            </div>
                                        @endif
                                        @if($mitra->website && preg_match('#^https?://#i', $mitra->website))
                                            <a href="{{ $mitra->website }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none mt-2">
                                                Situs Mitra <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <hr class="my-4 opacity-10">

            {{-- 2. Daftar Lowongan Kerja & Magang/PKL --}}
            <div>
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
                    <div>
                        <span class="badge rounded-pill badge-soft-warning mb-2">Bursa Kerja Khusus</span>
                        <h2 class="h4 fw-bold text-brand mb-1">Lowongan Kerja &amp; PKL ({{ $lowonganList->count() }})</h2>
                        <p class="small text-muted mb-0">Temukan peluang magang PKL maupun lowongan kerja sesuai kompetensi keahlian.</p>
                    </div>
                </div>

                <x-search-bar :action="route('public.bkk')" placeholder="Cari judul atau lokasi..." :reset-url="route('public.bkk')">
                    <div class="col-12 col-md-3">
                        <label for="filter-tipe" class="form-label small text-muted fw-medium mb-1">Jenis Lowongan</label>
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
                                $isBuka = $statusEfektif === \App\Enums\StatusLowongan::Buka;
                                $kontak = \App\Support\Helpers::formatKontakAtauLink($lowongan->kontak_atau_link);
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="card card-elevated card-hover-accent h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <x-badge-status :status="$lowongan->tipe" />
                                            <span class="badge rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 {{ $isBuka ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                                <span class="status-dot {{ $isBuka ? 'bg-success' : 'bg-secondary' }}" aria-hidden="true"></span>
                                                {{ $statusEfektif->label() }}
                                            </span>
                                        </div>

                                        <h3 class="h5 fw-bold mb-1">{{ $lowongan->judul }}</h3>
                                        <div class="small text-brand fw-semibold mb-2">
                                            <i class="bi bi-building me-1" aria-hidden="true"></i>{{ $lowongan->mitraIndustri?->nama ?? 'Mitra Industri' }}
                                        </div>

                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            <span class="badge rounded-pill badge-soft-primary">
                                                <i class="bi bi-diagram-3 me-1" aria-hidden="true"></i>{{ $lowongan->jurusan?->singkatan ?? 'Semua Jurusan' }}
                                            </span>
                                            @if($lowongan->lokasi)
                                                <span class="badge rounded-pill bg-light text-secondary border">
                                                    <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $lowongan->lokasi }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="small text-muted mb-3">
                                            <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>Batas: {{ \App\Support\Helpers::tanggalIndonesia($lowongan->batas_pendaftaran) }}
                                        </div>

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
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <x-badge-status :status="$lowongan->tipe" />
                                                <span class="badge rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 {{ $isBuka ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                                    <span class="status-dot {{ $isBuka ? 'bg-success' : 'bg-secondary' }}" aria-hidden="true"></span>
                                                    {{ $statusEfektif->label() }}
                                                </span>
                                                <span class="badge rounded-pill badge-soft-primary">{{ $lowongan->jurusan?->singkatan ?? 'Semua Jurusan' }}</span>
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

                                            @if($isBuka)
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
        </div>
    </section>
@endsection
