@extends('layouts.dashboard')

@section('title', 'Edit Ekstrakurikuler')

@section('content')
    <x-page-header title="Edit Ekstrakurikuler" subtitle="Perbarui jadwal, pembina, atau kuota ekstrakurikuler.">
        <a href="{{ route('admin.ekstrakurikuler.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.ekstrakurikuler.update', $ekstrakurikuler) }}" enctype="multipart/form-data" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.ekstrakurikuler._form', ['ekstrakurikuler' => $ekstrakurikuler])
        </form>
    </x-card>
@endsection
