@php($mitraIndustri ??= null)

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="nama" label="Nama Perusahaan / Mitra" :value="$mitraIndustri?->nama" required />
        <x-form.input name="bidang" label="Bidang Usaha" :value="$mitraIndustri?->bidang" />
        <x-form.input name="website" label="Website (https://...)" :value="$mitraIndustri?->website" />
        <x-form.input name="alamat" label="Alamat" :value="$mitraIndustri?->alamat" />
    </div>
    <div class="col-md-6">
        <x-form.textarea name="deskripsi" label="Deskripsi Kerja Sama" :value="$mitraIndustri?->deskripsi" rows="4" />
        <x-form.file
            name="logo"
            label="Logo Mitra (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$mitraIndustri?->logo ? asset('storage/'.$mitraIndustri->logo) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
        <x-form.checkbox name="is_active" label="Mitra aktif dan tampil di halaman BKK" :checked="$mitraIndustri ? $mitraIndustri->is_active : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Mitra</button>
    <a href="{{ route('admin.mitra-industri.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
