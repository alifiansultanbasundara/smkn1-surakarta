@extends('layouts.dashboard')

@section('title', 'Edit Mata Pelajaran')

@section('content')
    <x-page-header title="Edit Mata Pelajaran" subtitle="Perbarui data mata pelajaran.">
        <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.mata-pelajaran.update', $mataPelajaran) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.mata-pelajaran._form', ['mataPelajaran' => $mataPelajaran])
        </form>
    </x-card>
@endsection
