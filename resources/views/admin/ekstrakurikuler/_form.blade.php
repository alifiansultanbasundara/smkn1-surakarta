@php($ekstrakurikuler ??= null)

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="nama" label="Nama Ekstrakurikuler" :value="$ekstrakurikuler?->nama" required />
        <x-form.select name="pembina_id" label="Pembina (Guru)" :options="$pembinaList" :selected="$ekstrakurikuler?->pembina_id" placeholder="-- Pilih Guru Pembina --" />
        <x-form.textarea name="deskripsi" label="Deskripsi" :value="$ekstrakurikuler?->deskripsi" rows="4" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="jadwal" label="Jadwal Kegiatan" :value="$ekstrakurikuler?->jadwal" help="Contoh: Jumat, 15.00 - 17.00" />
        <x-form.input name="tempat" label="Tempat" :value="$ekstrakurikuler?->tempat" />
        <x-form.input name="kuota" label="Kuota Maksimal (Kosongkan jika tanpa batas)" type="number" min="1" :value="$ekstrakurikuler?->kuota" />
        <x-form.file
            name="gambar"
            label="Gambar (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$ekstrakurikuler?->gambar ? asset('storage/'.$ekstrakurikuler->gambar) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
        <x-form.checkbox name="is_active" label="Aktif dan tampil di publik &amp; pendaftaran siswa" :checked="$ekstrakurikuler ? $ekstrakurikuler->is_active : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Ekstrakurikuler</button>
    <a href="{{ route('admin.ekstrakurikuler.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
