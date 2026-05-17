@extends('layouts.app')

@section('title', 'Edit Perangkat')

@section('content')
<div class="card card-custom shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">Edit Data Perangkat</h1>
        <p class="text-muted mb-4">Perbarui informasi inventaris komputer.</p>

        <form method="POST" action="{{ route('inventaris.update', $inventari) }}">
            @csrf
            @method('PUT')

            @include('inventaris.form', ['inventari' => $inventari])

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Perbarui Perangkat</button>
            </div>
        </form>
    </div>
</div>
@endsection
