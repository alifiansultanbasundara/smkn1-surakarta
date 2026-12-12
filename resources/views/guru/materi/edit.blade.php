@extends('layouts.dashboard')

@section('title', 'Edit Materi')

@section('content')
    <x-page-header :title="'Edit Materi: '.$materi->judul" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <a href="{{ route('guru.materi.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.materi.update', [$penugasan, $materi]) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('guru.materi._form', ['materi' => $materi])
        </form>
    </x-card>
@endsection
