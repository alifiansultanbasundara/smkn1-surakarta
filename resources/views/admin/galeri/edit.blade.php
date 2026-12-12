@extends('layouts.dashboard')

@section('title', 'Edit Item Galeri')

@section('content')
    <x-page-header title="Edit Item Galeri" subtitle="Perbarui informasi foto atau video galeri.">
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.galeri.update', $galeri) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.galeri._form', ['galeri' => $galeri])
        </form>
    </x-card>
@endsection
