@extends('layouts.public')

@section('title', $berita->judul)
@section('meta_description', $berita->ringkasan)

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <a href="{{ route('public.berita.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Berita
                    </a>

                    <article class="card card-elevated overflow-hidden">
                        <img
                            src="{{ $berita->cover ? asset('storage/'.$berita->cover) : asset('images/placeholder/berita.svg') }}"
                            alt="{{ $berita->judul }}"
                            class="w-100"
                            style="max-height: 380px; object-fit: cover;"
                        >
                        <div class="card-body p-4 p-lg-5">
                            <div class="small text-muted mb-2">
                                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                {{ \App\Support\Helpers::tanggalIndonesia($berita->terbit_pada, true) }}
                                &middot;
                                <i class="bi bi-person me-1" aria-hidden="true"></i>
                                {{ $berita->penulis?->name ?? 'Tim Redaksi Sekolah' }}
                            </div>
                            <h1 class="h2 fw-bold text-brand mb-3">{{ $berita->judul }}</h1>
                            <p class="lead text-muted mb-4">{{ $berita->ringkasan }}</p>

                            <div class="d-grid gap-3">
                                @foreach(\App\Support\Helpers::pecahParagraf($berita->isi) as $paragraf)
                                    <p class="mb-0 lh-lg">{{ $paragraf }}</p>
                                @endforeach
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <x-card title="Berita Lainnya">
                        @if($beritaLain->isEmpty())
                            <p class="small text-muted mb-0">Belum ada berita lainnya.</p>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach($beritaLain as $lain)
                                    <a href="{{ route('public.berita.show', $lain->slug) }}" class="list-group-item list-group-item-action px-0">
                                        <div class="fw-semibold small text-dark">{{ $lain->judul }}</div>
                                        <div class="small text-muted">{{ \App\Support\Helpers::tanggalIndonesia($lain->terbit_pada) }}</div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </x-card>
                </div>
            </div>
        </div>
    </section>
@endsection
