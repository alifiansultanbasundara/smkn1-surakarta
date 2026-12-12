@extends('layouts.dashboard')

@section('title', 'Buat Tugas')

@section('content')
    <x-page-header :title="'Buat Tugas: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.tugas.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.tugas.store', $penugasan) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('guru.tugas._form')
        </form>
    </x-card>
@endsection
