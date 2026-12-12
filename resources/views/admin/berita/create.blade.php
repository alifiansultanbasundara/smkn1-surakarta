@extends('layouts.dashboard')

@section('title', 'Tambah Berita')

@section('content')
    <x-page-header title="Tambah Berita" subtitle="Tulis berita kegiatan baru dengan format teks biasa yang aman.">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.berita._form')
        </form>
    </x-card>
@endsection
