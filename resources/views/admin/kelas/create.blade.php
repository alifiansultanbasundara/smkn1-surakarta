@extends('layouts.dashboard')

@section('title', 'Tambah Kelas')

@section('content')
    <x-page-header title="Tambah Kelas" subtitle="Buat kelas baru pada tahun ajaran dan jurusan tertentu.">
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.kelas.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.kelas._form')
        </form>
    </x-card>
@endsection
