@php
    $materi ??= null;
    $tipeOpts = collect(\App\Enums\TipeMateri::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-7">
        <x-form.input name="judul" label="Judul Materi" :value="$materi?->judul" required />
        <x-form.textarea name="deskripsi" label="Deskripsi (Opsional)" :value="$materi?->deskripsi" rows="4" />
    </div>
    <div class="col-md-5">
        <x-form.select name="tipe" label="Tipe Materi" :options="$tipeOpts" :selected="$materi?->tipe?->value ?? 'file'" :placeholder="null" required />
        <x-form.file
            name="file_materi"
            label="Unggah Berkas (untuk tipe File)"
            help="PDF, Office, ZIP, JPG, atau PNG maksimal 10 MB."
        />
        @if($materi?->file_nama_asli)
            <div class="small text-muted mb-3">Berkas saat ini: <strong>{{ $materi->file_nama_asli }}</strong></div>
        @endif
        <x-form.input name="url" label="Tautan URL (untuk tipe Link)" :value="$materi?->url" placeholder="https://..." />
        <x-form.checkbox name="is_published" label="Publikasikan ke siswa kelas ini" :checked="$materi ? $materi->is_published : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Materi</button>
    <a href="{{ route('guru.materi.index', $penugasan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
