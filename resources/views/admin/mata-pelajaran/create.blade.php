@extends('layouts.dashboard')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
    <x-page-header title="Tambah Mata Pelajaran" subtitle="Buat mata pelajaran baru.">
        <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.mata-pelajaran.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.mata-pelajaran._form')
        </form>
    </x-card>
@endsection
