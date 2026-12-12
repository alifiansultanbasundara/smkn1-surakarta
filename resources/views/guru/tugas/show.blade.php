@extends('layouts.dashboard')

@section('title', 'Pengumpulan Tugas: '.$tugas->judul)

@section('content')
    <x-page-header :title="$tugas->judul" :subtitle="$penugasan->mataPelajaran->nama.' &middot; '.$penugasan->kelas->nama.' &middot; Batas: '.\App\Support\Helpers::tanggalIndonesia($tugas->batas_waktu, true)">
        <a href="{{ route('guru.tugas.edit', [$penugasan, $tugas]) }}" class="btn btn-outline-primary">Edit Tugas</a>
        <a href="{{ route('guru.tugas.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <x-card class="mb-4" title="Instruksi &amp; Lampiran">
        <p class="mb-2">{{ $tugas->instruksi }}</p>
        @if($tugas->lampiran_path)
            <a href="{{ route('berkas.tugas', $tugas) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-paperclip me-1" aria-hidden="true"></i> Unduh Lampiran ({{ $tugas->lampiran_nama_asli }})
            </a>
        @endif
    </x-card>

    <x-card title="Tabel Pengumpulan Siswa">
        <form method="GET" action="{{ route('guru.tugas.show', [$penugasan, $tugas]) }}" class="row g-2 align-items-end mb-3">
            <div class="col-md-4">
                <label for="status" class="form-label small text-muted mb-1">Filter Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Siswa</option>
                    <option value="belum" @selected($statusFilter === 'belum')>Belum Mengumpulkan</option>
                    <option value="sudah" @selected($statusFilter === 'sudah')>Sudah Mengumpulkan</option>
                    <option value="terlambat" @selected($statusFilter === 'terlambat')>Terlambat</option>
                    <option value="belum_dinilai" @selected($statusFilter === 'belum_dinilai')>Belum Dinilai</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('guru.tugas.show', [$penugasan, $tugas]) }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <x-table>
            <thead class="table-light">
                <tr>
                    <th>NIS &amp; Nama</th>
                    <th>Status</th>
                    <th>Waktu Kirim</th>
                    <th>Hasil Kerja</th>
                    <th>Nilai &amp; Umpan Balik</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswaList as $siswa)
                    @php($kumpul = $pengumpulanMap->get($siswa->id))
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $siswa->nama_lengkap }}</div>
                            <div class="small text-muted">NIS {{ $siswa->nis }}</div>
                        </td>
                        <td>
                            @if(! $kumpul)
                                <span class="badge bg-secondary">Belum</span>
                            @elseif($kumpul->apakahTerlambat())
                                <span class="badge bg-warning text-dark">Terlambat</span>
                            @else
                                <span class="badge bg-success">Tepat Waktu</span>
                            @endif
                        </td>
                        <td class="small">{{ $kumpul ? \App\Support\Helpers::tanggalIndonesia($kumpul->dikumpulkan_pada, true) : '-' }}</td>
                        <td class="small">
                            @if($kumpul)
                                @if($kumpul->file_path)
                                    <div>
                                        <a href="{{ route('berkas.pengumpulan', $kumpul) }}" class="btn btn-sm btn-outline-primary mb-1">
                                            <i class="bi bi-download me-1" aria-hidden="true"></i>{{ $kumpul->file_nama_asli }}
                                        </a>
                                    </div>
                                @endif
                                @if($kumpul->link)
                                    <div>
                                        <a href="{{ $kumpul->link }}" target="_blank" rel="noopener noreferrer">Buka Tautan Siswa</a>
                                    </div>
                                @endif
                                @if($kumpul->catatan)
                                    <div class="text-muted">{{ $kumpul->catatan }}</div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td style="min-width: 260px;">
                            @if($kumpul)
                                <form method="POST" action="{{ route('guru.tugas.pengumpulan.nilai', [$penugasan, $tugas, $kumpul]) }}" class="d-flex flex-column gap-1">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                            name="skor"
                                            value="{{ $kumpul->skor }}"
                                            class="form-control"
                                            placeholder="Skor (kosong=buka ulang)"
                                            aria-label="Skor tugas {{ $siswa->nama_lengkap }}"
                                        >
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                    <input
                                        type="text"
                                        name="umpan_balik"
                                        value="{{ $kumpul->umpan_balik }}"
                                        class="form-control form-control-sm"
                                        placeholder="Umpan balik guru..."
                                        aria-label="Umpan balik {{ $siswa->nama_lengkap }}"
                                    >
                                </form>
                            @else
                                <span class="small text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </x-card>
@endsection
