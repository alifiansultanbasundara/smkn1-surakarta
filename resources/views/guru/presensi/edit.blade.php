@extends('layouts.dashboard')

@section('title', 'Edit Sesi Presensi')

@section('content')
    <x-page-header :title="'Edit Presensi Pertemuan ke-'.$sesi->pertemuan_ke" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.presensi.show', [$penugasan, $sesi]) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.presensi.update', [$penugasan, $sesi]) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('guru.presensi._form', ['sesi' => $sesi, 'detailLama' => $detailLama])
        </form>
    </x-card>
@endsection
