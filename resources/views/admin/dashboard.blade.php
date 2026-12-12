@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
    <x-page-header title="Dashboard Admin" subtitle="Ringkasan data sekolah dan pengelolaan sistem." />
    <x-card title="Selamat Datang">
        <p class="mb-0">Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong> (Admin).</p>
    </x-card>
@endsection
