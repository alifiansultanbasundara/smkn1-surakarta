@extends('layouts.dashboard')

@section('title', 'Rekap Nilai - '.$penugasan->kelas->nama)

@section('content')
    <x-page-header :title="'Rekap Nilai: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama.' (KKM: '.$kkm.')'">
        <a href="{{ route('guru.penilaian.create', $penugasan) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Penilaian
        </a>
    </x-page-header>

    @include('guru.partials.nav-penugasan', ['penugasan' => $penugasan])

    <x-card>
        <x-search-bar :action="route('guru.penilaian.index', $penugasan)" placeholder="Cari nama siswa..." :reset-url="route('guru.penilaian.index', $penugasan)">
            <div class="col-12 col-md-3">
                <label for="jenis" class="form-label small text-muted mb-1">Jenis Penilaian</label>
                <select id="jenis" name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach(\App\Enums\JenisNilai::cases() as $case)
                        <option value="{{ $case->value }}" @selected($jenisFilter === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($siswaList->isEmpty())
            <x-empty-state icon="bi-award" title="Tidak ada siswa" description="Belum ada siswa aktif pada kelas ini." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        @foreach($penilaianList as $p)
                            <th class="text-center">
                                <a href="{{ route('guru.penilaian.edit', [$penugasan, $p]) }}" class="text-decoration-none d-block" title="Klik untuk ubah nilai {{ $p->judul }}">
                                    <span class="badge {{ $p->jenis->badge() }}">{{ $p->jenis->label() }}{{ $p->jenis->isTunggal() ? '' : ' '.$p->urutan }}</span>
                                    <div class="small text-dark mt-1">{{ $p->judul }}</div>
                                </a>
                            </th>
                        @endforeach
                        <th class="text-center">Tugas</th>
                        <th class="text-center">UH</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaList as $siswa)
                        @php($hasil = $rekapAkhir[$siswa->id])
                        <tr>
                            <td><code>{{ $siswa->nis }}</code></td>
                            <td class="fw-semibold">{{ $siswa->nama_lengkap }}</td>
                            @foreach($penilaianList as $p)
                                @php($n = $nilaiMap[$siswa->id][$p->id] ?? null)
                                <td class="text-center">
                                    {{ $n ? number_format((float) $n->skor, 2) : '-' }}
                                </td>
                            @endforeach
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
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        @endif
    </x-card>
@endsection
