@php
    $berita ??= null;
    $statusOpts = collect(\App\Enums\StatusBerita::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <x-form.input name="judul" label="Judul Berita" :value="$berita?->judul" required />
        <x-form.textarea name="ringkasan" label="Ringkasan Singkat" :value="$berita?->ringkasan" rows="2" help="Maksimal 300 karakter." required />
        <x-form.textarea name="isi" label="Isi Berita (Teks Biasa)" :value="$berita?->isi" rows="8" help="Pisahkan paragraf dengan baris kosong." required />
    </div>
    <div class="col-md-4">
        <x-form.select name="status" label="Status Publikasi" :options="$statusOpts" :selected="$berita?->status?->value ?? 'draft'" :placeholder="null" required />
        <x-form.input name="terbit_pada" label="Tanggal &amp; Jam Terbit" type="datetime-local" :value="$berita?->terbit_pada?->format('Y-m-d\TH:i')" help="Kosongkan untuk otomatis memakai waktu saat terbit." />
        <x-form.file
            name="cover"
            label="Gambar Cover (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$berita?->cover ? asset('storage/'.$berita->cover) : null"
            help="JPG, PNG, atau WEBP maksimal 2 MB."
        />
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Berita</button>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
