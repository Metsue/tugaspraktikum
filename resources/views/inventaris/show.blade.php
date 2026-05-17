@extends('layouts.app')

@section('title', 'Detail Perangkat')

@section('content')
<div class="card card-custom shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="h4 mb-1">Detail Perangkat</h1>
                <p class="text-muted mb-0">Informasi lengkap inventaris komputer.</p>
            </div>
            <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <dl class="row">
            <dt class="col-sm-3">Nama Perangkat</dt>
            <dd class="col-sm-9">{{ $inventari->nama_perangkat }}</dd>

            <dt class="col-sm-3">Jenis</dt>
            <dd class="col-sm-9">{{ $inventari->jenis }}</dd>

            <dt class="col-sm-3">Merek</dt>
            <dd class="col-sm-9">{{ $inventari->merek }}</dd>

            <dt class="col-sm-3">Tahun Pengadaan</dt>
            <dd class="col-sm-9">{{ $inventari->tahun_pengadaan }}</dd>

            <dt class="col-sm-3">Kondisi</dt>
            <dd class="col-sm-9">{{ $inventari->kondisi }}</dd>

            <dt class="col-sm-3">Jumlah</dt>
            <dd class="col-sm-9">{{ $inventari->jumlah }}</dd>

            <dt class="col-sm-3">Dibuat pada</dt>
            <dd class="col-sm-9">{{ $inventari->created_at->format('d M Y H:i') }}</dd>

            <dt class="col-sm-3">Terakhir diubah</dt>
            <dd class="col-sm-9">{{ $inventari->updated_at->format('d M Y H:i') }}</dd>
        </dl>
    </div>
</div>
@endsection
