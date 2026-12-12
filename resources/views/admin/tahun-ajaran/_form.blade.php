@php
    $tahunAjaran ??= null;
    $semesterOpts = collect(\App\Enums\Semester::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="nama" label="Tahun Ajaran" :value="$tahunAjaran?->nama" help="Format YYYY/YYYY, contoh: 2026/2027" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="semester" label="Semester" :options="$semesterOpts" :selected="$tahunAjaran?->semester?->value ?? 'ganjil'" :placeholder="null" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="tanggal_mulai" label="Tanggal Mulai" type="date" :value="$tahunAjaran?->tanggal_mulai?->format('Y-m-d')" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="tanggal_selesai" label="Tanggal Selesai" type="date" :value="$tahunAjaran?->tanggal_selesai?->format('Y-m-d')" required />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
