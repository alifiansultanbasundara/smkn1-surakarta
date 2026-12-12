@extends('layouts.dashboard')

@section('title', 'Tambah Item Galeri')

@section('content')
    <x-page-header title="Tambah Item Galeri" subtitle="Tambahkan foto kegiatan atau sematan video YouTube.">
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.galeri._form')
        </form>
    </x-card>
@endsection
