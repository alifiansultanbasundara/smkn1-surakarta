@php
    $mataPelajaran ??= null;
    $kelompokOpts = collect(\App\Enums\KelompokMapel::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <x-form.input name="kode" label="Kode Mapel" :value="$mataPelajaran?->kode" required help="Contoh: MTK, AKL-DAS" />
    </div>
    <div class="col-md-8">
        <x-form.input name="nama" label="Nama Mata Pelajaran" :value="$mataPelajaran?->nama" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="kelompok" label="Kelompok Mapel" :options="$kelompokOpts" :selected="$mataPelajaran?->kelompok?->value ?? 'umum'" :placeholder="null" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="jurusan_id" label="Jurusan (Wajib jika Kejuruan)" :options="$jurusanList" :selected="$mataPelajaran?->jurusan_id" placeholder="-- Pilih Jurusan (untuk Kejuruan) --" />
    </div>
    <div class="col-12">
        <x-form.checkbox name="is_active" label="Mata pelajaran aktif" :checked="$mataPelajaran ? $mataPelajaran->is_active : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Mapel</button>
    <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
