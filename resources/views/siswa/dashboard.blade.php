@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')

@section('content')
    <x-page-header title="Dashboard Siswa" subtitle="Ringkasan akademik, jadwal, tugas, dan presensi Anda." />
    <x-card title="Selamat Datang">
        <p class="mb-0">Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong> (Siswa).</p>
    </x-card>
@endsection
