@extends('layouts.dashboard')

@section('title', 'Tambah Siswa')

@section('content')
    <x-page-header title="Tambah Siswa Baru" subtitle="Akun login siswa (username = NIS) dan riwayat kelas awal dibuat otomatis.">
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.siswa.store') }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @include('admin.siswa._form', ['isCreate' => true, 'kelasList' => $kelasList])
        </form>
    </x-card>
@endsection
