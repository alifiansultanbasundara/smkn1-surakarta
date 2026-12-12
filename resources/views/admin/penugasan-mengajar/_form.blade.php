@php($penugasan ??= null)

<div class="row g-3">
    <div class="col-md-6">
        <x-form.select name="pegawai_id" label="Guru Pengampu" :options="$guruList" :selected="$penugasan?->pegawai_id" required />
        <x-form.select name="kelas_id" label="Kelas" :options="$kelasList" :selected="$penugasan?->kelas_id" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="mata_pelajaran_id" label="Mata Pelajaran" :options="$mapelList" :selected="$penugasan?->mata_pelajaran_id" required help="Mapel kejuruan harus sesuai jurusan kelas." />
        <x-form.input name="jam_per_minggu" label="Jam Pelajaran per Minggu (Opsional)" type="number" min="1" max="24" :value="$penugasan?->jam_per_minggu ?? 4" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Penugasan</button>
    <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
