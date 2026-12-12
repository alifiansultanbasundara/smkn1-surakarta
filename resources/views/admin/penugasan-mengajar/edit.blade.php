@extends('layouts.dashboard')

@section('title', 'Edit Penugasan Mengajar')

@section('content')
    <x-page-header title="Edit Penugasan Mengajar" subtitle="Mengganti guru pengampu menjaga nilai, materi, tugas, dan presensi tetap utuh.">
        <a href="{{ route('admin.penugasan-mengajar.show', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.penugasan-mengajar.update', $penugasan) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.penugasan-mengajar._form', ['penugasan' => $penugasan])
        </form>
    </x-card>
@endsection
