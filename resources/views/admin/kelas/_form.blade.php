@php($kelas ??= null)

<div class="row g-3">
    <div class="col-md-6">
        <x-form.select name="tahun_ajaran_id" label="Tahun Ajaran" :options="$tahunAjaranList" :selected="$kelas?->tahun_ajaran_id" required />
        <x-form.select name="jurusan_id" label="Kompetensi Keahlian" :options="$jurusanList" :selected="$kelas?->jurusan_id" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="tingkat" label="Tingkat" :options="[10 => 'Kelas X (10)', 11 => 'Kelas XI (11)', 12 => 'Kelas XII (12)']" :selected="$kelas?->tingkat ?? 10" required />
        <x-form.input name="nama" label="Nama Kelas" :value="$kelas?->nama" help="Contoh: X AKL 1" required />
        <x-form.select name="wali_kelas_id" label="Wali Kelas (Opsional)" :options="$guruList" :selected="$kelas?->wali_kelas_id" placeholder="-- Pilih Guru Wali Kelas --" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Kelas</button>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
