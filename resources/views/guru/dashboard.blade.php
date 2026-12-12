@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')

@section('content')
    <x-page-header title="Dashboard Guru" subtitle="Ringkasan jadwal mengajar dan kelas yang diampu." />
    <x-card title="Selamat Datang">
        <p class="mb-0">Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong> (Guru).</p>
    </x-card>
@endsection
