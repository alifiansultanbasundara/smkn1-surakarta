@extends('layouts.public')

@section('title', 'Kompetensi Keahlian')
@section('meta_description', 'Daftar kompetensi keahlian dan program studi vokasi di SMK N 1 Surakarta.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Kompetensi Keahlian</h1>
            <p class="text-white-50 mb-0">Pilihan program keahlian untuk membekali peserta didik dengan keterampilan profesional.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if($jurusanList->isEmpty())
                <x-empty-state icon="bi-diagram-3" title="Belum ada kompetensi keahlian" description="Data jurusan akan tampil setelah dipublikasikan oleh Admin." />
            @else
                <div class="row g-4">
                    @foreach($jurusanList as $jurusan)
                        @php($jumlahSiswa = (int) ($jumlahPerJurusan[$jurusan->id] ?? 0))
                        <div class="col-md-6 col-lg-4">
                            <div class="card card-elevated card-hover-accent h-100 overflow-hidden">
                                <img
                                    src="{{ $jurusan->gambar ? asset('storage/'.$jurusan->gambar) : asset('images/placeholder/jurusan.svg') }}"
                                    class="card-img-top"
                                    alt="{{ $jurusan->nama }}"
                                    loading="lazy"
                                    style="height: 190px; object-fit: cover;"
                                >
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge rounded-pill badge-soft-primary px-2 py-1">{{ $jurusan->singkatan }}</span>
                                        <span class="small text-muted">
                                            <i class="bi bi-people me-1" aria-hidden="true"></i>{{ $jumlahSiswa }} siswa aktif
                                        </span>
                                    </div>
                                    <h2 class="h5 fw-bold mb-2">{{ $jurusan->nama }}</h2>
                                    <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($jurusan->deskripsi, 120) }}</p>
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm align-self-start"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalJurusan{{ $jurusan->id }}"
                                    >
                                        Lihat Deskripsi Lengkap
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalJurusan{{ $jurusan->id }}" tabindex="-1" aria-labelledby="modalJurusanLabel{{ $jurusan->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title h5 fw-bold" id="modalJurusanLabel{{ $jurusan->id }}">
                                            {{ $jurusan->nama }} ({{ $jurusan->singkatan }})
                                        </h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="mb-2"><strong>Kode Jurusan:</strong> {{ $jurusan->kode }}</p>
                                        <p class="mb-3"><strong>Jumlah Siswa Aktif:</strong> {{ $jumlahSiswa }} siswa</p>
                                        <p class="text-muted mb-0">{{ $jurusan->deskripsi }}</p>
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
    </section>
@endsection
