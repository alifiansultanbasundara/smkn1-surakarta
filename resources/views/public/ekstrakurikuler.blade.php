@extends('layouts.public')

@section('title', 'Ekstrakurikuler')
@section('meta_description', 'Kegiatan ekstrakurikuler SMK N 1 Surakarta untuk pengembangan bakat, minat, dan karakter siswa.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Ekstrakurikuler</h1>
            <p class="text-white-50 mb-0">Wadah pengembangan minat, bakat, kepemimpinan, dan prestasi peserta didik.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-5">
                    <label for="filterEkskul" class="form-label fw-medium">Cari Ekstrakurikuler</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <input
                            type="search"
                            id="filterEkskul"
                            class="form-control"
                            placeholder="Ketik nama ekskul, pembina, atau jadwal..."
                            data-client-filter="[data-ekskul-card]"
                        >
                    </div>
                </div>
            </div>

            @if($ekskulList->isEmpty())
                <x-empty-state icon="bi-trophy" title="Belum ada ekstrakurikuler aktif" description="Daftar kegiatan ekstrakurikuler akan ditampilkan di sini." />
            @else
                <div class="row g-4">
                    @foreach($ekskulList as $ekskul)
                        <div
                            class="col-md-6 col-lg-4"
                            data-ekskul-card
                            data-search-text="{{ $ekskul->nama }} {{ $ekskul->pembina?->nama_lengkap }} {{ $ekskul->jadwal }} {{ $ekskul->tempat }}"
                        >
                            <div class="card card-elevated h-100 overflow-hidden">
                                <img
                                    src="{{ $ekskul->gambar ? asset('storage/'.$ekskul->gambar) : asset('images/placeholder/ekskul.svg') }}"
                                    class="card-img-top"
                                    alt="{{ $ekskul->nama }}"
                                    loading="lazy"
                                    style="height: 185px; object-fit: cover;"
                                >
                                <div class="card-body d-flex flex-column">
                                    <h2 class="h5 fw-bold mb-2">{{ $ekskul->nama }}</h2>
                                    <p class="small text-muted flex-grow-1">{{ $ekskul->deskripsi }}</p>
                                    <ul class="list-unstyled small text-muted mb-3 d-grid gap-1">
                                        <li><i class="bi bi-person-badge me-1 text-brand" aria-hidden="true"></i>Pembina: {{ $ekskul->pembina?->nama_lengkap ?? '-' }}</li>
                                        <li><i class="bi bi-clock me-1 text-brand" aria-hidden="true"></i>Jadwal: {{ $ekskul->jadwal ?? '-' }}</li>
                                        <li><i class="bi bi-geo-alt me-1 text-brand" aria-hidden="true"></i>Tempat: {{ $ekskul->tempat ?? '-' }}</li>
                                        <li><i class="bi bi-people me-1 text-brand" aria-hidden="true"></i>Kuota: {{ $ekskul->kuota ? $ekskul->kuota.' siswa' : 'Tanpa batas' }}</li>
                                    </ul>

                                    @auth
                                        @if(auth()->user()->isSiswa() && Route::has('siswa.ekskul.index'))
                                            <a href="{{ route('siswa.ekskul.index') }}" class="btn btn-primary btn-sm align-self-start">
                                                Daftar di Portal Siswa
                                            </a>
                                        @else
                                            <span class="small text-muted">Pendaftaran tersedia untuk akun Siswa.</span>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm align-self-start">
                                            Login Siswa untuk Daftar
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
