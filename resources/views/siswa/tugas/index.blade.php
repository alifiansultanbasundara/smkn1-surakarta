@extends('layouts.dashboard')

@section('title', 'Tugas Praktik')

@section('content')
    <x-page-header title="Tugas Praktik" subtitle="Daftar tugas kelas Anda beserta status pengumpulan." />

    @if(! $kelasAktif)
        <div class="alert alert-warning">
            Anda belum ditempatkan di kelas, hubungi Tata Usaha.
        </div>
    @else
        <x-card>
            <x-search-bar :action="route('siswa.tugas.index')" placeholder="Cari judul tugas..." :reset-url="route('siswa.tugas.index')">
                <div class="col-6 col-md-3">
                    <label for="mata_pelajaran_id" class="form-label small text-muted mb-1">Mata Pelajaran</label>
                    <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="form-select">
                        <option value="">Semua Mapel</option>
                        @foreach($mapelList as $id => $nama)
                            <option value="{{ $id }}" @selected((string) $mapelId === (string) $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="status" class="form-label small text-muted mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="belum" @selected($statusFilter === 'belum')>Belum Dikumpulkan</option>
                        <option value="sudah" @selected($statusFilter === 'sudah')>Sudah Dikumpulkan</option>
                        <option value="dinilai" @selected($statusFilter === 'dinilai')>Sudah Dinilai</option>
                    </select>
                </div>
            </x-search-bar>

            @if($tugasList->isEmpty())
                <x-empty-state icon="bi-clipboard-check" title="Belum ada tugas" description="Tugas praktik yang diberikan guru akan muncul di sini." />
            @else
                <x-table>
                    <thead class="table-light">
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Mapel &amp; Guru</th>
                            <th>Batas Waktu</th>
                            <th>Status Anda</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tugasList as $tugas)
                            @php($kumpul = $pengumpulanMap->get($tugas->id))
                            <tr>
                                <td class="fw-semibold">{{ $tugas->judul }}</td>
                                <td class="small">
                                    <div>{{ $tugas->penugasanMengajar?->mataPelajaran?->nama }}</div>
                                    <div class="text-muted">{{ $tugas->penugasanMengajar?->pegawai?->nama_lengkap }}</div>
                                </td>
                                <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($tugas->batas_waktu, true) }}</td>
                                <td>
                                    @if(! $kumpul)
                                        <span class="badge bg-secondary">Belum dikumpulkan</span>
                                    @elseif($kumpul->sudahDinilai())
                                        <span class="badge bg-primary">Dinilai ({{ number_format((float) $kumpul->skor, 2) }})</span>
                                    @elseif($kumpul->apakahTerlambat())
                                        <span class="badge bg-warning text-dark">Terlambat</span>
                                    @else
                                        <span class="badge bg-success">Sudah dikumpulkan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('siswa.tugas.show', $tugas) }}" class="btn btn-sm btn-primary">Buka Tugas</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>

                <x-pagination-info :paginator="$tugasList" />
            @endif
        </x-card>
    @endif
@endsection
