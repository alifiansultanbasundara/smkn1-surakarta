@php
    $galeri ??= null;
    $tipeOpts = collect(\App\Enums\TipeGaleri::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="judul" label="Judul" :value="$galeri?->judul" required />
        <x-form.input name="kategori" label="Kategori" :value="$galeri?->kategori ?? 'Kegiatan'" help="Contoh: Kegiatan, Praktikum, Prestasi, Ekstrakurikuler" />
        <x-form.textarea name="deskripsi" label="Deskripsi Singkat" :value="$galeri?->deskripsi" rows="3" />
    </div>
    <div class="col-md-6">
        <x-form.select name="tipe" label="Tipe Media" :options="$tipeOpts" :selected="$galeri?->tipe?->value ?? 'foto'" :placeholder="null" required />
        <x-form.file
            name="file_foto"
            label="Unggah Foto (untuk tipe Foto)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$galeri?->file_path ? asset('storage/'.$galeri->file_path) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
        <x-form.input
            name="youtube_url"
            label="Tautan / ID YouTube (untuk tipe Video)"
            :value="$galeri?->youtube_id ? 'https://www.youtube.com/watch?v='.$galeri->youtube_id : null"
            help="Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx atau https://youtu.be/xxxxxxxxxxx"
        />
        <x-form.input name="urutan" label="Urutan Tampil" type="number" :value="$galeri?->urutan ?? 0" min="0" />
        <x-form.checkbox name="is_published" label="Publikasikan ke halaman galeri" :checked="$galeri ? $galeri->is_published : true" />
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Galeri</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
