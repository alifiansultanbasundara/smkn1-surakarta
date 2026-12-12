@php($jurusan ??= null)

<div class="row g-3">
    <div class="col-md-4">
        <x-form.input name="kode" label="Kode Jurusan" :value="$jurusan?->kode" required help="Contoh: AKL, TJKT, MPLB" />
    </div>
    <div class="col-md-4">
        <x-form.input name="singkatan" label="Singkatan" :value="$jurusan?->singkatan" required />
    </div>
    <div class="col-md-4">
        <x-form.input name="nama" label="Nama Kompetensi Keahlian" :value="$jurusan?->nama" required />
    </div>
    <div class="col-md-8">
        <x-form.textarea name="deskripsi" label="Deskripsi" :value="$jurusan?->deskripsi" rows="4" required />
        <x-form.checkbox name="is_published" label="Publikasikan di halaman Kompetensi Keahlian" :checked="$jurusan ? $jurusan->is_published : true" />
    </div>
    <div class="col-md-4">
        <x-form.file
            name="gambar"
            label="Gambar (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$jurusan?->gambar ? asset('storage/'.$jurusan->gambar) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Jurusan</button>
    <a href="{{ route('admin.jurusan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
