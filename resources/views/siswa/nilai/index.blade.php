@extends('layouts.dashboard')

@section('title', 'Transkrip Nilai')

@section('content')
    <x-page-header title="Transkrip Nilai" :subtitle="'Rekap nilai per mata pelajaran (KKM: '.$kkm.')'" />

    <x-card class="mb-4">
        <form method="GET" action="{{ route('siswa.nilai.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="tahun_ajaran_id" class="form-label small text-muted mb-1">Tahun Ajaran</label>
                <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="form-select">
                    @foreach($riwayatList as $r)
                        <option value="{{ $r->tahun_ajaran_id }}" @selected($tahunAjaranDipilihId === $r->tahun_ajaran_id)>
                            {{ $r->tahunAjaran?->labelLengkap() }} &mdash; {{ $r->kelas?->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
            </div>
        </form>
    </x-card>

    @if(! $riwayatTerpilih)
        <div class="alert alert-warning">
            Anda belum ditempatkan di kelas, hubungi Tata Usaha.
        </div>
    @elseif(empty($transkrip))
        <x-card>
            <x-empty-state icon="bi-award" title="Belum ada mata pelajaran" description="Belum ada penugasan mengajar untuk kelas Anda pada periode ini." />
        </x-card>
    @else
        <x-card :title="'Kelas '.$riwayatTerpilih->kelas?->nama">
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th class="text-center">Tugas</th>
                        <th class="text-center">UH</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Predikat</th>
                        <th class="text-end">Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transkrip as $item)
                        @php
                            $pm = $item['penugasan'];
                            $hasil = $item['hasil'];
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $pm->mataPelajaran?->nama }}</td>
                            <td class="small">{{ $pm->pegawai?->nama_lengkap }}</td>
                            <td class="text-center small">{{ $hasil['rata_per_jenis']['tugas'] !== null ? number_format($hasil['rata_per_jenis']['tugas'], 2) : '-' }}</td>
                            <td class="text-center small">{{ $hasil['rata_per_jenis']['ulangan_harian'] !== null ? number_format($hasil['rata_per_jenis']['ulangan_harian'], 2) : '-' }}</td>
                            <td class="text-center small">{{ $hasil['rata_per_jenis']['uts'] !== null ? number_format($hasil['rata_per_jenis']['uts'], 2) : '-' }}</td>
                            <td class="text-center small">{{ $hasil['rata_per_jenis']['uas'] !== null ? number_format($hasil['rata_per_jenis']['uas'], 2) : '-' }}</td>
                            <td class="text-center fw-bold {{ $hasil['lulus_kkm'] === false ? 'text-danger' : 'text-brand' }}">
                                {{ $hasil['nilai_akhir'] !== null ? number_format($hasil['nilai_akhir'], 2) : '-' }}
                                @if($hasil['lulus_kkm'] === false)
                                    <div class="small fw-normal text-danger">Di bawah KKM</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $hasil['predikat'] === 'D' ? 'bg-danger' : 'bg-primary' }}">{{ $hasil['predikat'] }}</span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalNilai{{ $pm->id }}">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                @if($rataKeseluruhan !== null)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="6" class="text-end">Rata-rata Keseluruhan</th>
                            <th class="text-center text-brand">{{ number_format($rataKeseluruhan, 2) }}</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                @endif
            </x-table>
        </x-card>

        @foreach($transkrip as $item)
            @php($pm = $item['penugasan'])
            <div class="modal fade" id="modalNilai{{ $pm->id }}" tabindex="-1" aria-labelledby="modalNilaiLabel{{ $pm->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title h6 fw-bold" id="modalNilaiLabel{{ $pm->id }}">Rincian Penilaian: {{ $pm->mataPelajaran?->nama }}</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            @if($item['rincian']->isEmpty())
                                <p class="small text-muted mb-0">Belum ada skor penilaian pada mata pelajaran ini.</p>
                            @else
                                <x-table>
                                    <thead class="table-light">
                                        <tr>
                                            <th>Judul</th>
                                            <th>Jenis</th>
                                            <th>Tanggal</th>
                                            <th class="text-center">Skor</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($item['rincian'] as $nilai)
                                            <tr>
                                                <td class="fw-semibold">{{ $nilai->penilaian->judul }}</td>
                                                <td><x-badge-status :status="$nilai->penilaian->jenis" /></td>
                                                <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($nilai->penilaian->tanggal) }}</td>
                                                <td class="text-center fw-bold">{{ number_format((float) $nilai->skor, 2) }}</td>
                                                <td class="small text-muted">{{ $nilai->catatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </x-table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
