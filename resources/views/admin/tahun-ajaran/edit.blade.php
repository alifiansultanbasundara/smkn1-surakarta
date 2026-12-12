@extends('layouts.dashboard')

@section('title', 'Edit Tahun Ajaran')

@section('content')
    <x-page-header title="Edit Tahun Ajaran" subtitle="Perbarui rentang tanggal tahun ajaran.">
        <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.tahun-ajaran.update', $tahunAjaran) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.tahun-ajaran._form', ['tahunAjaran' => $tahunAjaran])
        </form>
    </x-card>
@endsection
