@extends('layouts.dashboard')

@section('title', 'Edit Biodata Siswa')

@section('content')
    <x-page-header title="Edit Biodata Siswa" subtitle="Perbarui biodata siswa. Untuk memindahkan kelas, gunakan halaman Detail Siswa.">
        <a href="{{ route('admin.siswa.show', $siswa) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.siswa.update', $siswa) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.siswa._form', ['siswa' => $siswa, 'isCreate' => false])
        </form>
    </x-card>
@endsection
