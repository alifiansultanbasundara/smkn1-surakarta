@php
    $sesi ??= null;
    $detailLama ??= collect();
    $statusOpts = \App\Enums\StatusPresensi::cases();
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <x-form.input name="tanggal" label="Tanggal" type="date" max="{{ date('Y-m-d') }}" :value="$sesi?->tanggal?->format('Y-m-d') ?? date('Y-m-d')" required />
    </div>
    <div class="col-md-2">
        <x-form.input name="pertemuan_ke" label="Pertemuan Ke" type="number" min="1" max="100" :value="$sesi?->pertemuan_ke ?? ($pertemuanBerikut ?? 1)" required />
    </div>
    <div class="col-md-7">
        <x-form.input name="topik" label="Topik Pembelajaran (Opsional)" :value="$sesi?->topik" />
    </div>
</div>

<x-table>
    <thead class="table-light">
        <tr>
            <th>NIS &amp; Nama Siswa</th>
            <th>Status Kehadiran</th>
            <th>Catatan</th>
            <th>Bukti Surat (Sakit/Izin, maks 2 MB)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswaList as $siswa)
            @php
                $lama = $detailLama->get($siswa->id);
                $statusVal = old('status.'.$siswa->id, $lama?->status?->value ?? \App\Enums\StatusPresensi::Hadir->value);
            @endphp
            <tr>
                <td>
                    <div class="fw-semibold">{{ $siswa->nama_lengkap }}</div>
                    <div class="small text-muted">NIS {{ $siswa->nis }}</div>
                </td>
                <td style="min-width: 150px;">
                    <select name="status[{{ $siswa->id }}]" class="form-select form-select-sm" aria-label="Status presensi {{ $siswa->nama_lengkap }}">
                        @foreach($statusOpts as $case)
                            <option value="{{ $case->value }}" @selected($statusVal === $case->value)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input
                        type="text"
                        name="catatan[{{ $siswa->id }}]"
                        value="{{ old('catatan.'.$siswa->id, $lama?->catatan) }}"
                        class="form-control form-control-sm"
                        placeholder="Catatan..."
                        aria-label="Catatan presensi {{ $siswa->nama_lengkap }}"
                    >
                </td>
                <td>
                    <input
                        type="file"
                        name="bukti[{{ $siswa->id }}]"
                        accept=".pdf,.jpg,.jpeg,.png"
                        class="form-control form-control-sm @error('bukti.'.$siswa->id) is-invalid @enderror"
                        aria-label="Bukti surat {{ $siswa->nama_lengkap }}"
                    >
                    @error('bukti.'.$siswa->id)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($lama?->bukti_path)
                        <div class="small mt-1">
                            <a href="{{ route('berkas.presensi', $lama) }}">Lihat bukti saat ini ({{ $lama->bukti_nama_asli }})</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</x-table>

<div class="mt-3 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Presensi</button>
    <a href="{{ route('guru.presensi.index', $penugasan) }}" class="btn btn-outline-secondary">Batal</a>
</div>
