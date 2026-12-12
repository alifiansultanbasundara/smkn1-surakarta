@extends('layouts.dashboard')

@section('title', 'Tambah Penilaian')

@section('content')
    <x-page-header :title="'Tambah Penilaian: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.penilaian.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.penilaian.store', $penugasan) }}" data-disable-on-submit>
            @csrf
            @include('guru.penilaian._form', ['urutanBerikut' => $urutanBerikut])
        </form>
    </x-card>
@endsection
