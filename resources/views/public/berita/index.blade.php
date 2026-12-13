@extends('layouts.public')

@section('title', 'Berita Sekolah')
@section('meta_description', 'Berita kegiatan, pengumuman resmi, dan artikel terbaru dari SMK N 1 Surakarta.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Berita Kegiatan</h1>
            <p class="text-white-50 mb-0">Kabar terbaru seputar kegiatan pembelajaran, prestasi, dan agenda sekolah.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <x-search-bar :action="route('public.berita.index')" placeholder="Cari judul berita..." :reset-url="route('public.berita.index')" />

            @if($beritaList->isEmpty())
                <x-empty-state icon="bi-newspaper" title="Berita tidak ditemukan" description="Coba ubah kata kunci pencarian atau kembali lagi nanti." />
            @else
                <div class="row g-4">
                    @foreach($beritaList as $berita)
                        <div class="col-md-6 col-lg-4">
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
                                        <span class="badge rounded-pill badge-soft-primary px-2 py-1">
                                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ \App\Support\Helpers::tanggalIndonesia($berita->terbit_pada) }}
                                        </span>
                                    </div>
                                    <h2 class="h5 fw-bold mb-2">{{ $berita->judul }}</h2>
                                    <p class="small text-muted flex-grow-1">{{ $berita->ringkasan }}</p>
                                    <a href="{{ route('public.berita.show', $berita->slug) }}" class="btn btn-sm btn-outline-primary align-self-start">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <x-pagination-info :paginator="$beritaList" />
            @endif
        </div>
    </section>
@endsection
