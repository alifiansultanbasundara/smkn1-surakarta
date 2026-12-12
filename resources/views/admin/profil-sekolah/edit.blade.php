@extends('layouts.dashboard')

@section('title', 'Edit Baris Profil Sekolah')

@section('content')
    <x-page-header title="Edit Baris Profil Sekolah" subtitle="Perbarui nilai atau status publikasi informasi sekolah.">
        <a href="{{ route('admin.profil-sekolah.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.profil-sekolah.update', $profilSekolah) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.profil-sekolah._form', ['profilSekolah' => $profilSekolah])
        </form>
    </x-card>
@endsection
