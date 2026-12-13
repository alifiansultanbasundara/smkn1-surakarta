@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Website resmi SMK N 1 Surakarta: informasi profil sekolah, kompetensi keahlian, berita kegiatan, galeri, ekstrakurikuler, dan BKK.')

@section('content')
    {{-- 1. Hero Carousel --}}
    <section aria-label="Sorotan Utama">
        <h1 class="visually-hidden">{{ $pengaturan['hero_judul'] ?? 'SMK Negeri 1 Surakarta' }}</h1>
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                @php
                    $slides = [
                        ['img' => 'images/placeholder/hero-1.svg', 'judul' => $pengaturan['hero_judul'] ?? 'SMK Negeri 1 Surakarta', 'sub' => $pengaturan['hero_subjudul'] ?? 'Pendidikan Vokasi Unggul, Berkarakter, dan Siap Kerja.'],
                        ['img' => 'images/placeholder/hero-2.svg', 'judul' => 'Kompetensi Keahlian Terpadu', 'sub' => 'Pembelajaran berbasis praktik industri dan teknologi informasi terkini.'],
                        ['img' => 'images/placeholder/hero-3.svg', 'judul' => 'Bursa Kerja Khusus & Mitra DUDI', 'sub' => 'Menghubungkan peserta didik dan lulusan dengan dunia usaha serta industri.'],
                    ];
                @endphp
                @foreach($slides as $idx => $slide)
                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                        <img src="{{ asset($slide['img']) }}" class="d-block w-100" alt="{{ $slide['judul'] }}">
                        <div class="carousel-caption hero-overlay d-flex flex-column justify-content-end h-100 bottom-0 start-0 end-0 pb-5">
                            <div class="container px-4 px-md-3">
                                <div class="mx-auto" style="max-width: 720px;">
                                    <p class="hero-caption-desc lead text-white mb-3">{{ $slide['sub'] }}</p>
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        <a href="{{ route('public.profil') }}" class="btn btn-accent px-4">Profil Sekolah</a>
                                        <a href="{{ route('public.bkk') }}" class="btn btn-outline-light px-4">Info BKK &amp; Mitra</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Slide berikutnya">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    {{-- 2. Statistik Dinamis dari DB --}}
    <section class="py-5 bg-white border-bottom" data-aos="fade-up">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <x-stat-card
                        label="Siswa Aktif"
                        :value="$statistik['siswa_aktif']"
                        icon="bi-people-fill"
                        :counter="true"
                        :subtext="'L: '.$statistik['siswa_laki'].' / P: '.$statistik['siswa_perempuan']"
                    />
                </div>
                <div class="col-6 col-lg-3">
                    <x-stat-card
                        label="Guru Aktif"
                        :value="$statistik['guru_aktif']"
                        icon="bi-person-workspace"
                        :counter="true"
                        :subtext="'L: '.$statistik['guru_laki'].' / P: '.$statistik['guru_perempuan']"
                    />
                </div>
                <div class="col-6 col-lg-3">
                    <x-stat-card
                        label="Kompetensi Keahlian"
                        :value="$statistik['jurusan']"
                        icon="bi-diagram-3-fill"
                        :counter="true"
                        subtext="Program keahlian aktif"
                    />
                </div>
                <div class="col-6 col-lg-3">
                    <x-stat-card
                        label="Mitra Industri"
                        :value="$statistik['mitra']"
                        icon="bi-building-check"
                        :counter="true"
                        subtext="Kerja sama DUDI"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Profil Singkat & Video Profil --}}
    <section class="py-5" data-aos="fade-up">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="{{ !empty($pengaturan['video_profil_youtube_id']) ? 'col-lg-6' : 'col-12' }}">
                    <span class="badge bg-primary-subtle text-brand mb-2">Tentang Sekolah</span>
                    <h2 class="h3 fw-bold text-brand mb-3">Profil Singkat SMK N 1 Surakarta</h2>
                    <p class="text-muted mb-3">{{ $pengaturan['sejarah'] ?? 'Informasi profil sekolah tersedia pada halaman Profil Sekolah.' }}</p>
                    <p class="fw-medium mb-4">
                        <span class="text-brand">Visi:</span> {{ $pengaturan['visi'] ?? '-' }}
                    </p>
                    <a href="{{ route('public.profil') }}" class="btn btn-primary">
                        Selengkapnya tentang Profil <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
                @if(!empty($pengaturan['video_profil_youtube_id']))
                    <div class="col-lg-6">
                        <x-youtube-embed :youtube-id="$pengaturan['video_profil_youtube_id']" title="Video Profil SMK N 1 Surakarta" />
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 4. Berita Terbaru --}}
    <section class="py-5 bg-white border-top border-bottom" data-aos="fade-up">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 fw-bold text-brand mb-1">Berita Kegiatan Terbaru</h2>
                    <p class="text-muted small mb-0">Informasi kegiatan, pengumuman, dan prestasi sekolah.</p>
                </div>
                <a href="{{ route('public.berita.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Berita</a>
            </div>

            @if($beritaTerbaru->isEmpty())
                <x-empty-state icon="bi-newspaper" title="Belum ada berita terbit" description="Berita kegiatan sekolah akan tampil di sini." />
            @else
                <div class="row g-4">
                    @foreach($beritaTerbaru as $berita)
                        <div class="col-md-4">
                            <article class="card card-elevated card-hover-accent h-100 overflow-hidden">
                                <img
                                    src="{{ $berita->cover ? asset('storage/'.$berita->cover) : asset('images/placeholder/berita.svg') }}"
                                    class="card-img-top"
                                    alt="{{ $berita->judul }}"
                                    loading="lazy"
                                    style="height: 200px; object-fit: cover;"
                                >
                                <div class="card-body d-flex flex-column">
                                    <div class="small text-muted mb-2">
                                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                        {{ \App\Support\Helpers::tanggalIndonesia($berita->terbit_pada) }}
                                    </div>
                                    <h3 class="h6 fw-bold mb-2">{{ $berita->judul }}</h3>
                                    <p class="small text-muted flex-grow-1">{{ $berita->ringkasan }}</p>
                                    <a href="{{ route('public.berita.show', $berita->slug) }}" class="btn btn-sm btn-outline-primary align-self-start">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Galeri Pilihan --}}
    <section class="py-5" data-aos="fade-up">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 fw-bold text-brand mb-1">Galeri Kegiatan</h2>
                    <p class="text-muted small mb-0">Dokumentasi foto dan video aktivitas sekolah.</p>
                </div>
                <a href="{{ route('public.galeri') }}" class="btn btn-outline-primary btn-sm">Lihat Galeri</a>
            </div>

            @if($galeriPilihan->isEmpty())
                <x-empty-state icon="bi-images" title="Galeri masih kosong" description="Dokumentasi kegiatan akan segera ditambahkan." />
            @else
                <div class="row g-3">
                    @foreach($galeriPilihan as $item)
                        <div class="col-6 col-md-4">
                            @if($item->tipe === \App\Enums\TipeGaleri::Foto)
                                <a
                                    href="{{ $item->file_path ? asset('storage/'.$item->file_path) : asset('images/placeholder/galeri.svg') }}"
                                    class="glightbox d-block card card-elevated card-hover-accent overflow-hidden text-decoration-none"
                                    data-gallery="beranda-galeri"
                                    data-title="{{ $item->judul }}"
                                    data-description="{{ $item->deskripsi }}"
                                >
                                    <img
                                        src="{{ $item->file_path ? asset('storage/'.$item->file_path) : asset('images/placeholder/galeri.svg') }}"
                                        alt="{{ $item->judul }}"
                                        loading="lazy"
                                        class="w-100"
                                        style="height: 190px; object-fit: cover;"
                                    >
                                    <div class="p-2 bg-white">
                                        <div class="small fw-semibold text-dark text-truncate">{{ $item->judul }}</div>
                                    </div>
                                </a>
                            @else
                                <a
                                    href="https://www.youtube-nocookie.com/embed/{{ $item->youtube_id }}"
                                    class="glightbox d-block card card-elevated card-hover-accent overflow-hidden text-decoration-none position-relative"
                                    data-gallery="beranda-galeri"
                                    data-title="{{ $item->judul }}"
                                >
                                    <img src="{{ asset('images/placeholder/galeri.svg') }}" alt="{{ $item->judul }}" loading="lazy" class="w-100" style="height: 190px; object-fit: cover;">
                                    <span class="position-absolute top-50 start-50 translate-middle badge rounded-pill bg-danger px-3 py-2">
                                        <i class="bi bi-play-fill fs-5" aria-hidden="true"></i> Video
                                    </span>
                                    <div class="p-2 bg-white">
                                        <div class="small fw-semibold text-dark text-truncate">{{ $item->judul }}</div>
                                    </div>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 6. Kompetensi Keahlian --}}
    <section class="py-5 bg-white border-top border-bottom" data-aos="fade-up">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 fw-bold text-brand mb-1">Kompetensi Keahlian</h2>
                    <p class="text-muted small mb-0">Program keahlian yang membekali kompetensi vokasi peserta didik.</p>
                </div>
                <a href="{{ route('public.jurusan') }}" class="btn btn-outline-primary btn-sm">Semua Jurusan</a>
            </div>

            @if($jurusanList->isEmpty())
                <x-empty-state icon="bi-diagram-3" title="Belum ada jurusan dipublikasikan" description="Data kompetensi keahlian belum tersedia." />
            @else
                <div class="row g-3">
                    @foreach($jurusanList as $jurusan)
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-elevated card-hover-accent h-100">
                                <div class="card-body d-flex flex-column">
                                    <span class="badge rounded-pill badge-soft-primary align-self-start mb-2">{{ $jurusan->singkatan }}</span>
                                    <h3 class="h6 fw-bold mb-2">{{ $jurusan->nama }}</h3>
                                    <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($jurusan->deskripsi, 100) }}</p>
                                    <a href="{{ route('public.jurusan') }}" class="small fw-semibold text-decoration-none">Lihat detail &rarr;</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 7. Info BKK Terbaru --}}
    <section class="py-5" data-aos="fade-up">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 fw-bold text-brand mb-1">Info BKK &amp; Peluang Karier</h2>
                    <p class="text-muted small mb-0">Informasi lowongan kerja dan praktik kerja lapangan (PKL).</p>
                </div>
                <a href="{{ route('public.bkk') }}" class="btn btn-outline-primary btn-sm">Lihat BKK</a>
            </div>

            @if($lowonganTerbaru->isEmpty())
                <x-empty-state icon="bi-briefcase" title="Belum ada lowongan terbuka" description="Informasi lowongan BKK akan ditampilkan di sini." />
            @else
                <div class="row g-3">
                    @foreach($lowonganTerbaru as $lowongan)
                        @php($statusEfektif = $lowongan->statusEfektif())
                        <div class="col-md-4">
                            <div class="card card-elevated card-hover-accent h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <x-badge-status :status="$lowongan->tipe" />
                                        <span class="badge rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1 {{ $statusEfektif === \App\Enums\StatusLowongan::Buka ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                            <span class="status-dot {{ $statusEfektif === \App\Enums\StatusLowongan::Buka ? 'bg-success' : 'bg-secondary' }}" aria-hidden="true"></span>
                                            {{ $statusEfektif->label() }}
                                        </span>
                                    </div>
                                    <h3 class="h6 fw-bold mb-1">{{ $lowongan->judul }}</h3>
                                    <div class="small text-brand fw-medium mb-2">{{ $lowongan->mitraIndustri?->nama ?? 'Mitra Industri' }}</div>
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        <span class="badge badge-soft-primary">{{ $lowongan->jurusan?->singkatan ?? 'Semua Jurusan' }}</span>
                                        @if($lowongan->lokasi)
                                            <span class="badge bg-light text-secondary border"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $lowongan->lokasi }}</span>
                                        @endif
                                    </div>
                                    <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($lowongan->deskripsi, 95) }}</p>
                                    <a href="{{ route('public.bkk') }}" class="btn btn-sm btn-outline-primary align-self-start">Lihat Info BKK</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
