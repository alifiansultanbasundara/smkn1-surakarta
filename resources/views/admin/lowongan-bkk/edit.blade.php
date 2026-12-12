@extends('layouts.dashboard')

@section('title', 'Edit Lowongan BKK')

@section('content')
    <x-page-header title="Edit Lowongan BKK" subtitle="Perbarui rincian lowongan BKK.">
        <a href="{{ route('admin.lowongan-bkk.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.lowongan-bkk.update', $lowonganBkk) }}" data-disable-on-submit>
            @csrf
            @method('PUT')
            @include('admin.lowongan-bkk._form', ['lowonganBkk' => $lowonganBkk])
        </form>
    </x-card>
@endsection
