@php
    $pegawai ??= null;
    $tipeOpts = collect(\App\Enums\TipePegawai::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-form.input name="nip" label="NIP (Username Login Guru)" :value="$pegawai?->nip" required help="Untuk data contoh gunakan awalan 9999." />
        <x-form.input name="nama_lengkap" label="Nama Lengkap" :value="$pegawai?->nama_lengkap" required />
        <x-form.select name="tipe" label="Tipe Pegawai" :options="$tipeOpts" :selected="$pegawai?->tipe?->value ?? 'guru'" :placeholder="null" required />
        <x-form.input name="jabatan" label="Jabatan" :value="$pegawai?->jabatan" required />
    </div>
    <div class="col-md-6">
        <x-form.select name="jenis_kelamin" label="Jenis Kelamin" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="$pegawai?->jenis_kelamin ?? 'L'" :placeholder="null" required />
        <x-form.input name="no_hp" label="No. HP (Opsional)" :value="$pegawai?->no_hp" />
        <x-form.input name="email" label="Email (Opsional)" type="email" :value="$pegawai?->email" />
        <x-form.file
            name="foto"
            label="Foto Profil (Opsional)"
            accept="image/jpeg,image/png,image/webp"
            :preview="true"
            :current-image="$pegawai?->foto ? asset('storage/'.$pegawai->foto) : null"
            help="JPG, PNG, WEBP maksimal 2 MB."
        />
        <x-form.checkbox name="status_aktif" label="Pegawai berstatus aktif" :checked="$pegawai ? $pegawai->status_aktif : true" />
    </div>
</div>

<div class="mt-2 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Pegawai</button>
    <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
