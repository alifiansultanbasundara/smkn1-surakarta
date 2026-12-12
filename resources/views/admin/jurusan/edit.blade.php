@extends('layouts.dashboard')

@section('title', 'Edit Jurusan')

@section('content')
    <x-page-header title="Edit Kompetensi Keahlian" subtitle="Perbarui informasi jurusan.">
        <a href="{{ route('admin.jurusan.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.jurusan.update', $jurusan) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.jurusan._form', ['jurusan' => $jurusan])
        </form>
    </x-card>
@endsection
