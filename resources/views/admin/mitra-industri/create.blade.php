@extends('layouts.dashboard')

@section('title', 'Tambah Mitra Industri')

@section('content')
    <x-page-header title="Tambah Mitra Industri" subtitle="Daftarkan perusahaan mitra baru.">
        <a href="{{ route('admin.mitra-industri.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.mitra-industri.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.mitra-industri._form')
        </form>
    </x-card>
@endsection
