@extends('layouts.dashboard')

@section('title', 'Edit Mitra Industri')

@section('content')
    <x-page-header title="Edit Mitra Industri" subtitle="Perbarui data mitra industri.">
        <a href="{{ route('admin.mitra-industri.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.mitra-industri.update', $mitraIndustri) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.mitra-industri._form', ['mitraIndustri' => $mitraIndustri])
        </form>
    </x-card>
@endsection
