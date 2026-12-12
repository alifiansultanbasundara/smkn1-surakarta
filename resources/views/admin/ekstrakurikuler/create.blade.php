@extends('layouts.dashboard')

@section('title', 'Tambah Ekstrakurikuler')

@section('content')
    <x-page-header title="Tambah Ekstrakurikuler" subtitle="Tambahkan kegiatan ekstrakurikuler baru.">
        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.ekstrakurikuler.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.ekstrakurikuler._form')
        </form>
    </x-card>
@endsection
