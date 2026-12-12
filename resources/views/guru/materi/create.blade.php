@extends('layouts.dashboard')

@section('title', 'Tambah Materi')

@section('content')
    <x-page-header :title="'Tambah Materi: '.$penugasan->mataPelajaran->nama" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.materi.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.materi.store', $penugasan) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('guru.materi._form')
        </form>
    </x-card>
@endsection
