@extends('layouts.dashboard')

@section('title', 'Tahun Ajaran')

@section('content')
    <x-page-header title="Tahun Ajaran" subtitle="Kelola tahun ajaran dan semester aktif sekolah.">
        <a href="{{ route('admin.tahun-ajaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Tahun Ajaran
        </a>
    </x-page-header>

    <x-card>
        <x-search-bar :action="route('admin.tahun-ajaran.index')" placeholder="Cari tahun ajaran (mis. 2026/2027)..." :reset-url="route('admin.tahun-ajaran.index')" />

        @if($tahunAjaranList->isEmpty())
            <x-empty-state icon="bi-calendar-range" title="Belum ada tahun ajaran" description="Tambahkan periode tahun ajaran sekolah." />
        @else
            <x-table>
                <thead class="table-light">
                    <tr>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Periode</th>
                        <th>Jumlah Kelas</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tahunAjaranList as $ta)
                        <tr>
                            <td class="fw-semibold">{{ $ta->nama }}</td>
                            <td><x-badge-status :status="$ta->semester" /></td>
                            <td class="small">{{ \App\Support\Helpers::tanggalIndonesia($ta->tanggal_mulai) }} s.d. {{ \App\Support\Helpers::tanggalIndonesia($ta->tanggal_selesai) }}</td>
                            <td class="small">{{ $ta->kelas_count }} kelas</td>
                            <td>
                                <x-badge-status :status="$ta->is_active" :label="$ta->is_active ? 'Aktif' : 'Nonaktif'" />
                            </td>
                            <td class="text-end text-nowrap">
                                @unless($ta->is_active)
                                    <form method="POST" action="{{ route('admin.tahun-ajaran.aktifkan', $ta) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">Jadikan Aktif</button>
                                    </form>
                                @endunless
                                <a href="{{ route('admin.tahun-ajaran.edit', $ta) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <x-delete-button :action="route('admin.tahun-ajaran.destroy', $ta)" :message="'Hapus tahun ajaran '.$ta->labelLengkap().'?'" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-table>

            <x-pagination-info :paginator="$tahunAjaranList" />
        @endif
    </x-card>
@endsection
