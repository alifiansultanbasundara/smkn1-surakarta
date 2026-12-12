@php
    $penilaian ??= null;
    $nilaiLama ??= collect();
    $jenisOpts = collect(\App\Enums\JenisNilai::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <x-form.select name="jenis" label="Jenis Penilaian" :options="$jenisOpts" :selected="$penilaian?->jenis?->value ?? 'tugas'" :placeholder="null" required />
    </div>
    <div class="col-md-2">
        <x-form.input name="urutan" label="Urutan" type="number" min="1" max="50" :value="$penilaian?->urutan ?? ($urutanBerikut['tugas'] ?? 1)" help="UTS/UAS otomatis 1." />
    </div>
    <div class="col-md-4">
        <x-form.input name="judul" label="Judul Penilaian" :value="$penilaian?->judul" required placeholder="Contoh: Tugas 1 / UTS" />
    </div>
    <div class="col-md-3">
        <x-form.input name="tanggal" label="Tanggal Pelaksanaan" type="date" max="{{ date('Y-m-d') }}" :value="$penilaian?->tanggal?->format('Y-m-d') ?? date('Y-m-d')" required />
    </div>
</div>

@error('skor')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<h2 class="h6 fw-bold text-brand mb-2">Daftar Skor Siswa (0 sampai 100, kosongkan jika tidak mengikuti)</h2>
<x-table>
    <thead class="table-light">
        <tr>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th style="width: 160px;">Skor</th>
            <th>Catatan (Opsional)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswaList as $siswa)
            @php($lama = $nilaiLama->get($siswa->id))
            <tr>
                <td><code>{{ $siswa->nis }}</code></td>
                <td class="fw-semibold">{{ $siswa->nama_lengkap }}</td>
                <td>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        name="skor[{{ $siswa->id }}]"
                        value="{{ old('skor.'.$siswa->id, $lama?->skor) }}"
                        class="form-control form-control-sm @error('skor.'.$siswa->id) is-invalid @enderror"
                        aria-label="Skor {{ $siswa->nama_lengkap }}"
                    >
                    @error('skor.'.$siswa->id)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </td>
                <td>
                    <input
                        type="text"
                        name="catatan[{{ $siswa->id }}]"
                        value="{{ old('catatan.'.$siswa->id, $lama?->catatan) }}"
                        class="form-control form-control-sm"
                        placeholder="Catatan opsional"
                        aria-label="Catatan {{ $siswa->nama_lengkap }}"
                    >
                </td>
            </tr>
        @endforeach
    </tbody>
</x-table>

<div class="mt-3 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
    <a href="{{ route('guru.penilaian.index', $penugasan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
