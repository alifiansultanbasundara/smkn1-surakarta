@extends('layouts.public')

@section('title', 'Galeri Foto & Video')
@section('meta_description', 'Galeri dokumentasi foto dan video kegiatan peserta didik SMK N 1 Surakarta.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Galeri Kegiatan</h1>
            <p class="text-white-50 mb-0">Dokumentasi foto dan video aktivitas pembelajaran, praktikum, dan prestasi.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter kategori galeri">
                <button type="button" class="btn btn-outline-primary btn-sm active" data-gallery-filter="semua">Semua</button>
                @foreach($kategoriList as $kat)
                    <button type="button" class="btn btn-outline-primary btn-sm" data-gallery-filter="{{ $kat }}">{{ $kat }}</button>
                @endforeach
            </div>

            @if($galeriList->isEmpty())
                <x-empty-state icon="bi-images" title="Galeri belum tersedia" description="Item galeri foto dan video akan muncul di sini setelah dipublikasikan." />
            @else
                <div class="row g-3">
                    @foreach($galeriList as $item)
                        <div class="col-6 col-md-4 col-lg-3" data-gallery-item data-kategori="{{ $item->kategori ?? 'Umum' }}">
                            @if($item->tipe === \App\Enums\TipeGaleri::Foto)
                                <a
                                    href="{{ $item->file_path ? asset('storage/'.$item->file_path) : asset('images/placeholder/galeri.svg') }}"
                                    class="glightbox card card-elevated h-100 overflow-hidden text-decoration-none"
                                    data-gallery="galeri-sekolah"
                                    data-title="{{ $item->judul }}"
                                    data-description="{{ $item->deskripsi }}"
                                >
                                    <img
                                        src="{{ $item->file_path ? asset('storage/'.$item->file_path) : asset('images/placeholder/galeri.svg') }}"
                                        alt="{{ $item->judul }}"
                                        loading="lazy"
                                        class="w-100"
                                        style="height: 185px; object-fit: cover;"
                                    >
                                    <div class="card-body p-2">
                                        <div class="small fw-semibold text-dark text-truncate">{{ $item->judul }}</div>
                                        <div class="small text-muted">{{ $item->kategori ?? 'Umum' }}</div>
                                    </div>
                                </a>
                            @else
                                <button
                                    type="button"
                                    class="card card-elevated h-100 w-100 p-0 overflow-hidden text-start border-0"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalVideo{{ $item->id }}"
                                >
                                    <div class="position-relative w-100">
                                        <img src="{{ asset('images/placeholder/galeri.svg') }}" alt="{{ $item->judul }}" loading="lazy" class="w-100" style="height: 185px; object-fit: cover;">
                                        <span class="position-absolute top-50 start-50 translate-middle badge rounded-pill bg-danger px-3 py-2">
                                            <i class="bi bi-play-fill fs-5" aria-hidden="true"></i> Video
                                        </span>
                                    </div>
                                    <div class="card-body p-2 w-100">
                                        <div class="small fw-semibold text-dark text-truncate">{{ $item->judul }}</div>
                                        <div class="small text-muted">{{ $item->kategori ?? 'Video' }}</div>
                                    </div>
                                </button>

                                <div class="modal fade" id="modalVideo{{ $item->id }}" tabindex="-1" aria-labelledby="modalVideoLabel{{ $item->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title h6 fw-bold" id="modalVideoLabel{{ $item->id }}">{{ $item->judul }}</h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <x-youtube-embed :youtube-id="$item->youtube_id" :title="$item->judul" />
                                                @if($item->deskripsi)
                                                    <p class="small text-muted mt-3 mb-0">{{ $item->deskripsi }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
