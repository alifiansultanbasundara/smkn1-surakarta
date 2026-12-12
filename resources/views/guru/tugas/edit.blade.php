@extends('layouts.dashboard')

@section('title', 'Edit Tugas')

@section('content')
    <x-page-header :title="'Edit Tugas: '.$tugas->judul" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.tugas.show', [$penugasan, $tugas]) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.tugas.update', [$penugasan, $tugas]) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('guru.tugas._form', ['tugas' => $tugas])
        </form>
    </x-card>
@endsection
