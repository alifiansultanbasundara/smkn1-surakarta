@extends('layouts.dashboard')

@section('title', 'Catat Sesi Presensi')

@section('content')
    <x-page-header :title="'Catat Presensi: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.presensi.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.presensi.store', $penugasan) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('guru.presensi._form', ['pertemuanBerikut' => $pertemuanBerikut])
        </form>
    </x-card>
@endsection
