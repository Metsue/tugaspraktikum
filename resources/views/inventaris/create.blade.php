@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
<div class="card card-custom shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">Tambah Perangkat Inventaris</h1>
        <p class="text-muted mb-4">Isi semua kolom untuk menyimpan data perangkat baru.</p>

        <form method="POST" action="{{ route('inventaris.store') }}">
            @csrf

            @include('inventaris.form', ['inventari' => null])

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perangkat</button>
            </div>
        </form>
    </div>
</div>
@endsection
