@extends('layouts.dashboard')

@section('title', 'Guru & Karyawan')

@section('content')
    <x-page-header title="Guru &amp; Karyawan" subtitle="Kelola data pendidik dan tenaga kependidikan. Akun login dibuat otomatis untuk tipe Guru.">
        <a href="{{ route('admin.pegawai.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Pegawai
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.pegawai.index')" placeholder="Cari NIP, nama, atau jabatan..." :reset-url="route('admin.pegawai.index')">
            <div class="col-12 col-md-3">
                <label for="tipe" class="form-label small text-muted mb-1">Tipe</label>
                <select id="tipe" name="tipe" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach(\App\Enums\TipePegawai::cases() as $case)
                        <option value="{{ $case->value }}" @selected($tipe === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
        </x-search-bar>

        @if($pegawaiList->isEmpty())
            <x-empty-state icon="bi-person-badge" title="Belum ada data pegawai" description="Tambahkan guru atau karyawan baru." :action-url="route('admin.pegawai.create')" action-label="Tambah Pegawai" />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>NIP</th>
                        <th>Nama &amp; Jabatan</th>
                        <th>Tipe</th>
                        <th>Mapel Diampu (dari Penugasan)</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawaiList as $pegawai)
                        <tr>
                            <td><code>{{ $pegawai->nip }}</code></td>
                            <td>
                                <a href="{{ route('admin.pegawai.show', $pegawai) }}" class="fw-semibold text-decoration-none">{{ $pegawai->nama_lengkap }}</a>
                                <div class="small text-muted">{{ $pegawai->jabatan }}</div>
                            </td>
                            <td><x-badge-status :status="$pegawai->tipe" /></td>
                            <td class="small">
                                @if($pegawai->penugasanMengajar->isEmpty())
                                    <span class="text-muted">-</span>
                                @else
                                    @foreach($pegawai->penugasanMengajar->take(3) as $pm)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $pm->mataPelajaran?->nama }} ({{ $pm->kelas?->nama }})
                                        </span>
                                    @endforeach
                                    @if($pegawai->penugasanMengajar->count() > 3)
                                        <span class="small text-muted">+{{ $pegawai->penugasanMengajar->count() - 3 }} lainnya</span>
                                    @endif
                                @endif
                            </td>
                            <td><x-badge-status :status="$pegawai->status_aktif" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pegawai.show', $pegawai) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.pegawai.destroy', $pegawai)" :message="'Hapus pegawai '.$pegawai->nama_lengkap.'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$pegawaiList" />
        @endif
    </x-card>
@endsection
