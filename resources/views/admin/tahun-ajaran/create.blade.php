@extends('layouts.dashboard')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
    <x-page-header title="Tambah Tahun Ajaran" subtitle="Buat periode semester baru.">
        <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.tahun-ajaran.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.tahun-ajaran._form')
        </form>
    </x-card>
@endsection
