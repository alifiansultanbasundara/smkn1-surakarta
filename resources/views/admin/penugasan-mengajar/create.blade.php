@extends('layouts.dashboard')

@section('title', 'Tambah Penugasan Mengajar')

@section('content')
    <x-page-header title="Tambah Penugasan Mengajar" subtitle="Tetapkan guru pengampu untuk kelas dan mata pelajaran tertentu.">
        <a href="{{ route('admin.penugasan-mengajar.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.penugasan-mengajar.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.penugasan-mengajar._form')
        </form>
    </x-card>
@endsection
