@php
    $tugas ??= null;
    $tipeOpts = collect(\App\Enums\TipePengumpulan::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-7">
        <x-form.input name="judul" label="Judul Tugas" :value="$tugas?->judul" required />
        <x-form.textarea name="instruksi" label="Instruksi Pengerjaan" :value="$tugas?->instruksi" rows="5" required />
    </div>
    <div class="col-md-5">
        <x-form.select name="tipe_pengumpulan" label="Jenis Pengumpulan" :options="$tipeOpts" :selected="$tugas?->tipe_pengumpulan?->value ?? 'keduanya'" :placeholder="null" required />
        <x-form.input name="batas_waktu" label="Batas Waktu Pengumpulan" type="datetime-local" :value="$tugas?->batas_waktu?->format('Y-m-d\TH:i')" required />
        <x-form.file name="lampiran" label="Lampiran Soal (Opsional)" help="Maksimal 10 MB." />
        @if($tugas?->lampiran_nama_asli)
            <div class="small text-muted mb-3">Lampiran saat ini: <strong>{{ $tugas->lampiran_nama_asli }}</strong></div>
        @endif
        <x-form.checkbox name="is_published" label="Publikasikan ke siswa kelas ini" :checked="$tugas ? $tugas->is_published : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Tugas</button>
    <a href="{{ route('guru.tugas.index', $penugasan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
