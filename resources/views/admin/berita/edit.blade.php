@extends('layouts.dashboard')

@section('title', 'Edit Berita')

@section('content')
    <x-page-header title="Edit Berita" subtitle="Perbarui isi, status, atau gambar cover berita.">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.berita.update', $berita) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.berita._form', ['berita' => $berita])
        </form>
    </x-card>
@endsection
