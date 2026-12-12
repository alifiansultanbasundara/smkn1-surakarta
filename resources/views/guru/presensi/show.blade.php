@extends('layouts.dashboard')

@section('title', 'Detail Sesi Presensi')

@section('content')
    <x-page-header :title="'Presensi Pertemuan ke-'.$sesi->pertemuan_ke" :subtitle="$penugasan->mataPelajaran->nama.' &middot; '.$penugasan->kelas->nama.' &middot; '.\App\Support\Helpers::tanggalIndonesia($sesi->tanggal)">
        <a href="{{ route('guru.presensi.edit', [$penugasan, $sesi]) }}" class="btn btn-outline-primary">Edit Sesi</a>
        <a href="{{ route('guru.presensi.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card :title="'Topik: '.($sesi->topik ?? '-')">
        <x-table>
            <thead class="table-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th>Bukti</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sesi->detail as $detail)
                    <tr>
                        <td><code>{{ $detail->siswa?->nis }}</code></td>
                        <td class="fw-semibold">{{ $detail->siswa?->nama_lengkap }}</td>
                        <td><x-badge-status :status="$detail->status" /></td>
                        <td class="small">{{ $detail->catatan ?? '-' }}</td>
                        <td class="small">
                            @if($detail->bukti_path)
                                <a href="{{ route('berkas.presensi', $detail) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>{{ $detail->bukti_nama_asli }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </x-card>
@endsection
