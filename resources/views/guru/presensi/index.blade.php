@extends('layouts.dashboard')

@section('title', 'Presensi Kelas')

@section('content')
    <x-page-header :title="'Presensi: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.presensi.create', $penugasan) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Catat Sesi Presensi
        </a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <x-card class="mb-4">
        <x-search-bar :action="route('guru.presensi.index', $penugasan)" placeholder="Cari nama siswa pada rekap..." :reset-url="route('guru.presensi.index', $penugasan)">
            <div class="col-6 col-md-3">
                <label for="dari" class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label for="sampai" class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>
        </x-search-bar>

        <h2 class="h6 fw-bold text-brand mb-3">Daftar Sesi Pertemuan ({{ $sesiList->count() }})</h2>
        @if($sesiList->isEmpty())
            <x-empty-state icon="bi-calendar-check" title="Belum ada sesi presensi" description="Catat kehadiran siswa untuk pertemuan hari ini." :action-url="route('guru.presensi.create', $penugasan)" action-label="Catat Presensi" />
        @else
            <x-table class="mb-4">
                <thead class="table-light">
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Topik</th>
                        <th>Ringkasan (H/S/I/A)</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sesiList as $sesi)
                        @php
                            $h = $sesi->detail->where('status', \App\Enums\StatusPresensi::Hadir)->count();
                            $s = $sesi->detail->where('status', \App\Enums\StatusPresensi::Sakit)->count();
                            $i = $sesi->detail->where('status', \App\Enums\StatusPresensi::Izin)->count();
                            $a = $sesi->detail->where('status', \App\Enums\StatusPresensi::Alpha)->count();
                        @endphp
                        <tr>
                            <td class="fw-semibold">Pertemuan ke-{{ $sesi->pertemuan_ke }}</td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($sesi->tanggal) }}</td>
                            <td class="small">{{ $sesi->topik ?? '-' }}</td>
                            <td class="small">
                                <span class="badge bg-success">H: {{ $h }}</span>
                                <span class="badge bg-info text-dark">S: {{ $s }}</span>
                                <span class="badge bg-warning text-dark">I: {{ $i }}</span>
                                <span class="badge bg-danger">A: {{ $a }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('guru.presensi.show', [$penugasan, $sesi]) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('guru.presensi.edit', [$penugasan, $sesi]) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('guru.presensi.destroy', [$penugasan, $sesi])" :message="'Hapus sesi pertemuan ke-'.$sesi->pertemuan_ke.' beserta bukti terkait?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <h2 class="h6 fw-bold text-brand mb-3">Rekap Kehadiran Siswa</h2>
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        @foreach($sesiList as $sesi)
                            <th class="text-center">P{{ $sesi->pertemuan_ke }}</th>
                        @endforeach
                        <th class="text-center">H</th>
                        <th class="text-center">S</th>
                        <th class="text-center">I</th>
                        <th class="text-center">A</th>
                        <th class="text-center">% Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaList as $siswa)
                        @php($r = $rekapPerSiswa[$siswa->id])
                        <tr>
                            <td><code>{{ $siswa->nis }}</code></td>
                            <td class="fw-semibold">{{ $siswa->nama_lengkap }}</td>
                            @foreach($sesiList as $sesi)
                                @php($d = $detailMatriks[$siswa->id][$sesi->id] ?? null)
                                <td class="text-center">
                                    @if($d)
                                        <span class="badge {{ $d->status->badge() }}">{{ strtoupper(substr($d->status->value, 0, 1)) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-center">{{ $r['hadir'] }}</td>
                            <td class="text-center">{{ $r['sakit'] }}</td>
                            <td class="text-center">{{ $r['izin'] }}</td>
                            <td class="text-center">{{ $r['alpha'] }}</td>
                            <td class="text-center fw-bold">{{ number_format($r['persentase'], 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        @endif
    </x-card>
@endsection
