@extends('layouts.dashboard')

@section('title', 'Tambah Pegawai')

@section('content')
    <x-page-header title="Tambah Guru / Karyawan" subtitle="Tipe Guru otomatis memperoleh akun login menggunakan NIP.">
        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.pegawai.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.pegawai._form')
        </form>
    </x-card>
@endsection
