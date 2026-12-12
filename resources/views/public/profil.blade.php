@extends('layouts.public')

@section('title', 'Profil Sekolah')
@section('meta_description', 'Profil SMK N 1 Surakarta: visi, misi, sejarah singkat, statistik guru dan siswa, serta tabel informasi sekolah.')

@section('content')
    <section class="bg-brand text-white py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Profil Sekolah</h1>
            <p class="text-white-50 mb-0">Identitas, visi, misi, dan informasi resmi SMK N 1 Surakarta.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            {{-- Statistik Ringkas --}}
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3">
                    <x-stat-card label="Siswa Aktif" :value="$statistik['siswa_aktif']" icon="bi-people-fill" :subtext="'L: '.$statistik['siswa_laki'].' / P: '.$statistik['siswa_perempuan']" />
                </div>
                <div class="col-6 col-md-3">
                    <x-stat-card label="Guru Aktif" :value="$statistik['guru_aktif']" icon="bi-person-workspace" :subtext="'L: '.$statistik['guru_laki'].' / P: '.$statistik['guru_perempuan']" />
                </div>
                <div class="col-6 col-md-3">
                    <x-stat-card label="Kompetensi Keahlian" :value="$statistik['jurusan']" icon="bi-diagram-3-fill" />
                </div>
                <div class="col-6 col-md-3">
                    <x-stat-card label="Mitra Industri" :value="$statistik['mitra']" icon="bi-building-check" />
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <x-card title="Sejarah Singkat &amp; Visi" class="h-100">
                        <h3 class="h6 fw-bold text-brand">Sejarah Singkat</h3>
                        <p class="text-muted">{{ $pengaturan['sejarah'] ?? '-' }}</p>

                        <h3 class="h6 fw-bold text-brand mt-4">Visi Sekolah</h3>
                        <p class="mb-0">{{ $pengaturan['visi'] ?? '-' }}</p>
                    </x-card>
                </div>

                <div class="col-lg-6">
                    <x-card title="Misi Sekolah" class="h-100">
                        @php($misiBaris = \App\Support\Helpers::pecahBaris($pengaturan['misi'] ?? ''))
                        @if(empty($misiBaris))
                            <p class="text-muted mb-0">Belum ada data misi.</p>
                        @else
                            <ol class="ps-3 mb-0 d-grid gap-2">
                                @foreach($misiBaris as $baris)
                                    <li>{{ $baris }}</li>
                                @endforeach
                            </ol>
                        @endif
                    </x-card>
                </div>
            </div>

            {{-- Tabel Informasi Profil Sekolah (wajib dari spesifikasi) --}}
            <x-card title="Tabel Informasi Profil Sekolah" subtitle="Data profil sekolah yang dikelola oleh Administrator.">
                @if($profilRows->isEmpty())
                    <x-empty-state icon="bi-building" title="Belum ada baris informasi profil" description="Admin dapat menambahkan dan mempublikasikan informasi sekolah." />
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 35%;">Informasi</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($profilRows as $row)
                                    <tr>
                                        <th scope="row" class="fw-semibold text-brand">{{ $row->label }}</th>
                                        <td>{{ $row->nilai }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </div>
    </section>
@endsection
