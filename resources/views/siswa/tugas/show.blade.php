@extends('layouts.dashboard')

@section('title', $tugas->judul)

@section('content')
    <x-page-header :title="$tugas->judul" :subtitle="$tugas->penugasanMengajar?->mataPelajaran?->nama.' &middot; '.$tugas->penugasanMengajar?->pegawai?->nama_lengkap">
        <a href="{{ route('siswa.tugas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-6">
            <x-card title="Instruksi Tugas">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <x-badge-status :status="$tugas->tipe_pengumpulan" />
                    <span class="badge {{ $tugas->batas_waktu->isPast() ? 'bg-danger' : 'bg-info text-dark' }}">
                        Batas: {{ \App\Support\Helpers::tanggalIndonesia($tugas->batas_waktu, true) }}
                    </span>
                </div>
                <p class="lh-lg">{{ $tugas->instruksi }}</p>

                @if($tugas->lampiran_path)
                    <a href="{{ route('berkas.tugas', $tugas) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-paperclip me-1" aria-hidden="true"></i> Unduh Lampiran ({{ $tugas->lampiran_nama_asli }})
                    </a>
                @endif
            </x-card>
        </div>

        <div class="col-lg-6">
            <x-card title="Pengumpulan Saya">
                @if($pengumpulan && $pengumpulan->sudahDinilai())
                    <div class="alert alert-success">
                        <div class="fw-bold fs-5">Nilai Anda: {{ number_format((float) $pengumpulan->skor, 2) }}</div>
                        @if($pengumpulan->umpan_balik)
                            <div class="mt-1"><strong>Umpan Balik Guru:</strong> {{ $pengumpulan->umpan_balik }}</div>
                        @endif
                    </div>
                    <p class="small text-muted">Tugas sudah dinilai sehingga pengumpulan terkunci.</p>
                @else
                    @if($pengumpulan)
                        <div class="alert alert-info small">
                            Dikumpulkan pada {{ \App\Support\Helpers::tanggalIndonesia($pengumpulan->dikumpulkan_pada, true) }}
                            @if($pengumpulan->apakahTerlambat())
                                <span class="badge bg-warning text-dark ms-1">Terlambat</span>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('siswa.tugas.kumpulkan', $tugas) }}" enctype="multipart/form-data" data-disable-on-submit>
                        @csrf

                        @if($tugas->tipe_pengumpulan->butuhFile())
                            <x-form.file
                                name="file_tugas"
                                label="Unggah Berkas Tugas"
                                help="Maksimal 10 MB (pdf, doc, docx, ppt, xls, zip, jpg, png, txt)."
                            />
                            @if($pengumpulan?->file_path)
                                <div class="small mb-3">
                                    Berkas terkirim: <a href="{{ route('berkas.pengumpulan', $pengumpulan) }}">{{ $pengumpulan->file_nama_asli }}</a>
                                </div>
                            @endif
                        @endif

                        @if($tugas->tipe_pengumpulan->butuhLink())
                            <x-form.input
                                name="link"
                                label="Tautan Hasil Kerja (http:// atau https://)"
                                :value="$pengumpulan?->link"
                                placeholder="https://..."
                            />
                        @endif

                        <x-form.textarea name="catatan" label="Catatan (Opsional)" :value="$pengumpulan?->catatan" rows="2" />

                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary">
                                {{ $pengumpulan ? 'Kirim Ulang Tugas' : 'Kumpulkan Tugas' }}
                            </button>
                        </div>
                    </form>

                    @if($pengumpulan)
                        <form method="POST" action="{{ route('siswa.tugas.tarik', $tugas) }}" class="mt-3" data-confirm="Tarik kembali pengumpulan tugas ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Tarik Pengumpulan</button>
                        </form>
                    @endif
                @endif
            </x-card>
        </div>
    </div>
@endsection
