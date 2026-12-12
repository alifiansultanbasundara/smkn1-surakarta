@extends('layouts.dashboard')

@section('title', 'Edit Penilaian')

@section('content')
    <x-page-header :title="'Edit Penilaian: '.$penilaian->judul" :subtitle="'Kelas '.$penugasan->kelas->nama">
        <x-delete-button :action="route('guru.penilaian.destroy', [$penugasan, $penilaian])" :message="'Hapus penilaian '.$penilaian->judul.' beserta '.$penilaian->nilai()->count().' skor siswa?'" label="Hapus Penilaian" size="md" />
        <a href="{{ route('guru.penilaian.index', $penugasan) }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('guru.penilaian.update', [$penugasan, $penilaian]) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('guru.penilaian._form', ['penilaian' => $penilaian, 'nilaiLama' => $nilaiLama])
        </form>
    </x-card>
@endsection
