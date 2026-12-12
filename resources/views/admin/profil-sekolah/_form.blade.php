@php($profilSekolah ??= null)

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="label" label="Label Informasi" :value="$profilSekolah?->label" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="urutan" label="Urutan Tampil" type="number" :value="$profilSekolah?->urutan ?? 1" min="0" required />
    </div>
    <div class="col-12">
        <x-form.textarea name="nilai" label="Nilai / Keterangan" :value="$profilSekolah?->nilai" rows="3" required />
        <x-form.checkbox name="is_published" label="Publikasikan baris ini di halaman Profil Sekolah" :checked="$profilSekolah ? $profilSekolah->is_published : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.profil-sekolah.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
