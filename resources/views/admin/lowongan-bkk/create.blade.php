@extends('layouts.dashboard')

@section('title', 'Tambah Lowongan BKK')

@section('content')
    <x-page-header title="Tambah Lowongan BKK" subtitle="Publikasikan lowongan PKL atau lowongan kerja.">
        <a href="{{ route('admin.lowongan-bkk.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.lowongan-bkk.store') }}" data-disable-on-submit>
            @csrf
            @include('admin.lowongan-bkk._form')
        </form>
    </x-card>
@endsection
