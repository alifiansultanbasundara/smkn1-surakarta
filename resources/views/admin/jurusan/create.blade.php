@extends('layouts.dashboard')

@section('title', 'Tambah Jurusan')

@section('content')
    <x-page-header title="Tambah Kompetensi Keahlian" subtitle="Buat program keahlian baru.">
        <a href="{{ route('admin.jurusan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.jurusan.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.jurusan._form')
        </form>
    </x-card>
@endsection
