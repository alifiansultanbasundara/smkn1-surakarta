@extends('layouts.dashboard')

@section('title', 'Ekstrakurikuler')

@section('content')
    <x-page-header title="Ekstrakurikuler" :subtitle="'Pendaftaran ekstrakurikuler tahun ajaran '.($tahunAjaran?->labelLengkap() ?? '-')" />

    {{-- Ekskul Saya --}}
    <x-card title="Ekskul Saya" class="mb-4">
        @if($pendaftaranSaya->isEmpty())
            <p class="small text-muted mb-0">Anda belum mendaftar ekstrakurikuler pada tahun ajaran ini.</p>
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Ekstrakurikuler</th>
                        <th>Pembina</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftaranSaya as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->ekstrakurikuler?->nama }}</td>
                            <td class="small">{{ $p->ekstrakurikuler?->pembina?->nama_lengkap ?? '-' }}</td>
                            <td><x-badge-status :status="$p->status" /></td>
                            <td class="small text-muted">{{ $p->catatan_admin ?? '-' }}</td>
                            <td class="text-end">
                                @if($p->status === \App\Enums\StatusPendaftaranEkskul::Menunggu)
                                    <form method="POST" action="{{ route('siswa.ekskul.batalkan', $p) }}" class="d-inline" data-confirm="Batalkan pendaftaran ekstrakurikuler ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                                    </form>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>
        @endif
    </x-card>

    {{-- Daftar Ekskul Aktif --}}
    <h2 class="h5 fw-bold text-brand mb-3">Pilihan Ekstrakurikuler Aktif</h2>
    @if($ekskulList->isEmpty())
        <x-card>
            <x-empty-state icon="bi-trophy" title="Belum ada ekstrakurikuler aktif" description="Daftar ekstrakurikuler akan muncul setelah diaktifkan oleh Admin." />
        </x-card>
    @else
        <div class="row g-3">
            @foreach($ekskulList as $ekskul)
                @php
                    $daftarSaya = $pendaftaranMap->get($ekskul->id);
                    $sisaKuota = $ekskul->kuota !== null ? max(0, $ekskul->kuota - $ekskul->terisi_count) : null;
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card card-elevated h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h3 class="h6 fw-bold mb-0">{{ $ekskul->nama }}</h3>
                                @if($daftarSaya)
                                    <x-badge-status :status="$daftarSaya->status" />
                                @endif
                            </div>
                            <p class="small text-muted flex-grow-1">{{ $ekskul->deskripsi }}</p>
                            <ul class="list-unstyled small text-muted mb-3 d-grid gap-1">
                                <li><i class="bi bi-person-badge me-1" aria-hidden="true"></i>Pembina: {{ $ekskul->pembina?->nama_lengkap ?? '-' }}</li>
                                <li><i class="bi bi-clock me-1" aria-hidden="true"></i>Jadwal: {{ $ekskul->jadwal ?? '-' }}</li>
                                <li><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Tempat: {{ $ekskul->tempat ?? '-' }}</li>
                                <li>
                                    <i class="bi bi-people me-1" aria-hidden="true"></i>
                                    Sisa Kuota: {{ $sisaKuota !== null ? $sisaKuota.' dari '.$ekskul->kuota : 'Tanpa batas' }}
                                </li>
                            </ul>

                            @if(! $daftarSaya || in_array($daftarSaya->status, [\App\Enums\StatusPendaftaranEkskul::Ditolak, \App\Enums\StatusPendaftaranEkskul::Dibatalkan], true))
                                <form method="POST" action="{{ route('siswa.ekskul.daftar', $ekskul) }}" data-disable-on-submit>
                                    @csrf
                                    <div class="mb-2">
                                        <input
                                            type="text"
                                            name="alasan"
                                            class="form-control form-control-sm"
                                            placeholder="Alasan mendaftar (opsional)"
                                            aria-label="Alasan mendaftar {{ $ekskul->nama }}"
                                        >
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        {{ $daftarSaya ? 'Daftar Ulang' : 'Daftar Ekskul' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
