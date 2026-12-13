@extends('layouts.dashboard')

@section('title', 'Rekap Presensi Pribadi')

@section('content')
    <x-page-header title="Rekap Presensi Pribadi" subtitle="Ringkasan dan riwayat kehadiran Anda per mata pelajaran." />

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-2"><x-stat-card label="Total Pertemuan" :value="$rekapTotal['total']" icon="bi-calendar3" /></div>
        <div class="col-6 col-md-2"><x-stat-card label="Hadir" :value="$rekapTotal['hadir']" icon="bi-check-circle" /></div>
        <div class="col-6 col-md-2"><x-stat-card label="Sakit" :value="$rekapTotal['sakit']" icon="bi-thermometer-half" /></div>
        <div class="col-6 col-md-2"><x-stat-card label="Izin" :value="$rekapTotal['izin']" icon="bi-envelope-paper" /></div>
        <div class="col-6 col-md-2"><x-stat-card label="Alpha" :value="$rekapTotal['alpha']" icon="bi-x-circle" /></div>
        <div class="col-6 col-md-2"><x-stat-card label="Kehadiran" :value="number_format($rekapTotal['persentase'], 1).'%'" icon="bi-percent" /></div>
    </div>

    @if(! empty($rekapPerMapel))
        <x-card title="Rekap per Mata Pelajaran" class="mb-4">
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th class="text-center">H</th>
                        <th class="text-center">S</th>
                        <th class="text-center">I</th>
                        <th class="text-center">A</th>
                        <th class="text-center">% Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekapPerMapel as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['penugasan']->mataPelajaran?->nama }}</td>
                            <td class="small">{{ $row['penugasan']->pegawai?->nama_lengkap }}</td>
                            <td class="text-center">{{ $row['rekap']['hadir'] }}</td>
                            <td class="text-center">{{ $row['rekap']['sakit'] }}</td>
                            <td class="text-center">{{ $row['rekap']['izin'] }}</td>
                            <td class="text-center">{{ $row['rekap']['alpha'] }}</td>
                            <td class="text-center fw-bold">{{ number_format($row['rekap']['persentase'], 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        </x-card>
    @endif

    <x-card title="Riwayat Kehadiran">
        <form method="GET" action="{{ route('siswa.presensi.index') }}" class="search-toolbar">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-lg">
                    <label for="mata_pelajaran_id" class="form-label small text-muted fw-medium mb-1">Mata Pelajaran</label>
                    <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="form-select">
                        <option value="">Semua Mapel</option>
                        @foreach($mapelList as $id => $nama)
                            <option value="{{ $id }}" @selected((string) $mapelId === (string) $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-auto">
                    <label for="dari" class="form-label small text-muted fw-medium mb-1">Dari Tanggal</label>
                    <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-6 col-md-3 col-lg-auto">
                    <label for="sampai" class="form-label small text-muted fw-medium mb-1">Sampai Tanggal</label>
                    <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-12 col-sm-auto d-flex gap-2 ms-lg-auto">
                    <button type="submit" class="btn btn-primary flex-fill flex-sm-grow-0 text-nowrap">
                        <i class="bi bi-funnel me-1" aria-hidden="true"></i> Filter
                    </button>
                    <a href="{{ route('siswa.presensi.index') }}" class="btn btn-outline-secondary flex-fill flex-sm-grow-0 text-nowrap">Reset</a>
                </div>
            </div>
        </form>

        @if($riwayat->isEmpty())
            <x-empty-state icon="bi-calendar-check" title="Belum ada riwayat presensi" description="Catatan presensi yang diisi guru akan muncul di sini." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pertemuan</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $detail)
                        <tr>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($detail->sesi?->tanggal) }}</td>
                            <td class="small">Ke-{{ $detail->sesi?->pertemuan_ke }}</td>
                            <td class="fw-semibold">{{ $detail->sesi?->penugasanMengajar?->mataPelajaran?->nama }}</td>
                            <td><x-badge-status :status="$detail->status" /></td>
                            <td class="small text-muted">{{ $detail->catatan ?? '-' }}</td>
                            <td class="small">
                                @if($detail->bukti_path)
                                    <a href="{{ route('berkas.presensi', $detail) }}" class="btn btn-sm btn-outline-primary">Buka Bukti</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$riwayat" />
        @endif
    </x-card>
@endsection
