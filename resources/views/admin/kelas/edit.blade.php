@extends('layouts.dashboard')

@section('title', 'Edit Kelas')

@section('content')
    <x-page-header title="Edit Kelas" subtitle="Perbarui nama kelas atau wali kelas.">
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.kelas.update', $kelas) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.kelas._form', ['kelas' => $kelas])
        </form>
    </x-card>
@endsection
