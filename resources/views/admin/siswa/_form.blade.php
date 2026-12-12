@php
    $siswa ??= null;
    $isCreate ??= false;
    $statusOpts = collect(\App\Enums\StatusSiswa::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="nis" label="NIS (Username Login)" :value="$siswa?->nis" required />
        <x-form.input name="nisn" label="NISN (10 digit angka, opsional)" :value="$siswa?->nisn" />
        <x-form.input name="nama_lengkap" label="Nama Lengkap" :value="$siswa?->nama_lengkap" required />
        <x-form.select name="jenis_kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="$siswa?->jenis_kelamin ?? 'L'" :placeholder="null" required />
        <div class="row g-2">
            <div class="col-sm-6">
                <x-form.input name="tempat_lahir" label="Tempat Lahir" :value="$siswa?->tempat_lahir" />
            </div>
            <div class="col-sm-6">
                <x-form.input name="tanggal_lahir" label="Tanggal Lahir" type="date" :value="$siswa?->tanggal_lahir?->format('Y-m-d')" />
            </div>
        </div>
    </div>
    <div class="col-md-6">
        @if($isCreate)
            <x-form.select name="kelas_id" label="Kelas Awal" :options="$kelasList" required />
        @endif
        <div class="row g-2">
            <div class="col-sm-6">
                <x-form.input name="tahun_masuk" label="Tahun Masuk" type="number" min="2000" max="{{ date('Y') }}" :value="$siswa?->tahun_masuk ?? date('Y')" required />
            </div>
            <div class="col-sm-6">
                <x-form.select name="status" label="Status Siswa" :options="$statusOpts" :selected="$siswa?->status?->value ?? 'aktif'" :placeholder="null" required />
            </div>
        </div>
        <x-form.input name="no_hp" label="No. HP Siswa" :value="$siswa?->no_hp" />
        <x-form.input name="nama_wali" label="Nama Orang Tua / Wali" :value="$siswa?->nama_wali" />
        <x-form.textarea name="alamat" label="Alamat" :value="$siswa?->alamat" rows="2" />
        <x-form.file
            name="foto"
            label="Foto Siswa (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$siswa?->foto ? asset('storage/'.$siswa->foto) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Siswa</button>
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
