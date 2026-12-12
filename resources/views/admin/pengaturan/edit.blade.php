@extends('layouts.dashboard')

@section('title', 'Pengaturan Situs & Akademik')

@section('content')
    <x-page-header title="Pengaturan Situs &amp; Akademik" subtitle="Ubah identitas publik beranda, kontak, bobot nilai, dan batas ekskul." />

    <x-card>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" data-disable-on-submit>
            @csrf
            @method('PUT')

            <h2 class="h6 fw-bold text-brand mb-3">Konten Publik &amp; Kontak</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <x-form.input name="hero_judul" label="Judul Hero Beranda" :value="$pengaturan['hero_judul'] ?? ''" required />
                </div>
                <div class="col-md-6">
                    <x-form.input name="hero_subjudul" label="Subjudul Hero Beranda" :value="$pengaturan['hero_subjudul'] ?? ''" required />
                </div>
                <div class="col-12">
                    <x-form.textarea name="sejarah" label="Sejarah Singkat" :value="$pengaturan['sejarah'] ?? ''" rows="3" required />
                </div>
                <div class="col-md-6">
                    <x-form.textarea name="visi" label="Visi Sekolah" :value="$pengaturan['visi'] ?? ''" rows="3" required />
                </div>
                <div class="col-md-6">
                    <x-form.textarea name="misi" label="Misi Sekolah (satu poin per baris)" :value="$pengaturan['misi'] ?? ''" rows="3" required />
                </div>
                <div class="col-md-6">
                    <x-form.input name="alamat" label="Alamat Sekolah" :value="$pengaturan['alamat'] ?? ''" required />
                </div>
                <div class="col-md-3">
                    <x-form.input name="telepon" label="Telepon" :value="$pengaturan['telepon'] ?? ''" required />
                </div>
                <div class="col-md-3">
                    <x-form.input name="email" label="Email" :value="$pengaturan['email'] ?? ''" required />
                </div>
                <div class="col-md-6">
                    <x-form.input
                        name="video_profil_youtube_id"
                        label="Tautan / ID Video Profil YouTube (Opsional)"
                        :value="$pengaturan['video_profil_youtube_id'] ?? ''"
                        help="Kosongkan bila belum ada video profil resmi."
                    />
                </div>
            </div>

            <hr>
            <h2 class="h6 fw-bold text-brand mb-3">Parameter Akademik &amp; Ekstrakurikuler</h2>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <x-form.input name="bobot_tugas" label="Bobot Tugas (%)" type="number" min="0" max="100" :value="$pengaturan['bobot_tugas'] ?? 20" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form.input name="bobot_ulangan_harian" label="Bobot Ulangan Harian (%)" type="number" min="0" max="100" :value="$pengaturan['bobot_ulangan_harian'] ?? 20" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form.input name="bobot_uts" label="Bobot UTS (%)" type="number" min="0" max="100" :value="$pengaturan['bobot_uts'] ?? 30" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form.input name="bobot_uas" label="Bobot UAS (%)" type="number" min="0" max="100" :value="$pengaturan['bobot_uas'] ?? 30" required />
                </div>
                <div class="col-md-4">
                    <x-form.input name="kkm" label="KKM Default" type="number" min="1" max="100" :value="$pengaturan['kkm'] ?? 75" required />
                </div>
                <div class="col-md-4">
                    <x-form.input name="maks_ekskul_per_siswa" label="Maksimal Ekskul per Siswa" type="number" min="1" max="10" :value="$pengaturan['maks_ekskul_per_siswa'] ?? 2" required />
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Semua Pengaturan</button>
        </form>
    </x-card>
@endsection
