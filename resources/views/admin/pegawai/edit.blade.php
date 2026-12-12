@extends('layouts.dashboard')

@section('title', 'Edit Pegawai')

@section('content')
    <x-page-header title="Edit Pegawai" subtitle="Perbarui data guru atau karyawan.">
        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.pegawai.update', $pegawai) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.pegawai._form', ['pegawai' => $pegawai])
        </form>
    </x-card>
@endsection
