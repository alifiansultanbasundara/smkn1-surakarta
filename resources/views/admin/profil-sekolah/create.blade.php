@extends('layouts.dashboard')

@section('title', 'Tambah Baris Profil Sekolah')

@section('content')
    <x-page-header title="Tambah Baris Profil Sekolah" subtitle="Tambahkan data pada tabel Informasi Profil Sekolah.">
        <a href="{{ route('admin.profil-sekolah.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.profil-sekolah.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.profil-sekolah._form')
        </form>
    </x-card>
@endsection
