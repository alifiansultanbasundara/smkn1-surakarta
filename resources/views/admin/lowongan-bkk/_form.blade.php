@php
    $lowonganBkk ??= null;
    $tipeOpts = collect(\App\Enums\TipeLowongan::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    $statusOpts = collect(\App\Enums\StatusLowongan::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="judul" label="Judul Lowongan" :value="$lowonganBkk?->judul" required />
        <x-form.select name="mitra_industri_id" label="Mitra Industri" :options="$mitraList" :selected="$lowonganBkk?->mitra_industri_id" placeholder="-- Pilih Mitra (Opsional) --" />
        <x-form.select name="jurusan_id" label="Jurusan Sasaran" :options="$jurusanList" :selected="$lowonganBkk?->jurusan_id" placeholder="-- Semua Jurusan --" />
        <x-form.select name="tipe" label="Tipe Lowongan" :options="$tipeOpts" :selected="$lowonganBkk?->tipe?->value ?? 'kerja'" :placeholder="null" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="lokasi" label="Lokasi Penempatan" :value="$lowonganBkk?->lokasi" />
        <x-form.input name="batas_pendaftaran" label="Batas Pendaftaran" type="date" :value="$lowonganBkk?->batas_pendaftaran?->format('Y-m-d')" />
        <x-form.input name="kontak_atau_link" label="Kontak atau Tautan Pendaftaran" :value="$lowonganBkk?->kontak_atau_link" help="Email, nomor kontak, atau URL https://..." />
        <x-form.select name="status" label="Status" :options="$statusOpts" :selected="$lowonganBkk?->status?->value ?? 'buka'" :placeholder="null" required />
    </div>
    <div class="col-md-6">
        <x-form.textarea name="deskripsi" label="Deskripsi Lowongan" :value="$lowonganBkk?->deskripsi" rows="4" required />
    </div>
    <div class="col-md-6">
        <x-form.textarea name="kualifikasi" label="Kualifikasi (satu poin per baris)" :value="$lowonganBkk?->kualifikasi" rows="4" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Lowongan</button>
    <a href="{{ route('admin.lowongan-bkk.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
