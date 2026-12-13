@extends('layouts.dashboard')

@section('title', 'Persetujuan Pendaftaran Ekstrakurikuler')

@section('content')
    <x-page-header title="Persetujuan Ekstrakurikuler" subtitle="Proses pendaftaran ekstrakurikuler siswa dengan pengecekan kuota otomatis." />

    <x-card>
        <x-search-bar :action="route('admin.pendaftaran-ekskul.index')" placeholder="Cari nama siswa..." :reset-url="route('admin.pendaftaran-ekskul.index')">
            <div class="col-6 col-md-3 col-lg-2">
                <label for="status" class="form-label small text-muted fw-medium mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(\App\Enums\StatusPendaftaranEkskul::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="ekstrakurikuler_id" class="form-label small text-muted fw-medium mb-1">Ekstrakurikuler</label>
                <select id="ekstrakurikuler_id" name="ekstrakurikuler_id" class="form-select">
                    <option value="">Semua Ekskul</option>
                    @foreach($ekskulList as $id => $nama)
                        <option value="{{ $id }}" @selected((string) $ekskulId === (string) $id)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($pendaftaranList->isEmpty())
            <x-empty-state icon="bi-check2-square" title="Tidak ada pendaftaran" description="Belum ada pendaftaran ekstrakurikuler yang sesuai filter." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Ekstrakurikuler</th>
                        <th>Alasan</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftaranList as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->siswa?->nama_lengkap }}</div>
                                <div class="small text-muted">NIS {{ $item->siswa?->nis }}</div>
                            </td>
                            <td class="small">{{ $item->siswa?->riwayatKelasAktif?->kelas?->nama ?? '-' }}</td>
                            <td class="fw-medium">{{ $item->ekstrakurikuler?->nama }}</td>
                            <td class="small text-muted">{{ $item->alasan ?? '-' }}</td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($item->created_at) }}</td>
                            <td>
                                <x-badge-status :status="$item->status" />
                                @if($item->catatan_admin)
                                    <div class="small text-muted mt-1">{{ $item->catatan_admin }}</div>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if($item->status === \App\Enums\StatusPendaftaranEkskul::Menunggu)
                                    <form method="POST" action="{{ route('admin.pendaftaran-ekskul.setujui', $item) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                    </form>
                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $item->id }}">
                                        Tolak
                                    </button>

                                    <div class="modal fade text-start" id="modalTolak{{ $item->id }}" tabindex="-1" aria-labelledby="modalTolakLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('admin.pendaftaran-ekskul.tolak', $item) }}" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h2 class="modal-title h6 fw-bold" id="modalTolakLabel{{ $item->id }}">Tolak Pendaftaran {{ $item->siswa?->nama_lengkap }}</h2>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <x-form.textarea name="catatan_admin" label="Alasan Penolakan (Wajib)" rows="3" required />
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Tolak Pendaftaran</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="small text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$pendaftaranList" />
        @endif
    </x-card>
@endsection
