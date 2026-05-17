@extends('layouts.app')

@section('title', 'Data Inventaris')

@section('content')
<div class="card card-custom shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div>
                <h1 class="h4 mb-1">Daftar Inventaris Laboratorium PILKOM</h1>
                <p class="text-muted mb-0">Kelola data perangkat komputer secara cepat dan modern dari indra</p>
            </div>
            <a href="{{ route('inventaris.create') }}" class="btn btn-primary mt-3 mt-md-0">Tambah Perangkat</a>
        </div>

        <form method="GET" action="{{ route('inventaris.index') }}" class="row gx-2 gy-2 mb-4">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Cari perangkat, jenis, merek, kondisi..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4 d-grid">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Perangkat</th>
                        <th>Jenis</th>
                        <th>Merek</th>
                        <th>Tahun</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventaris as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($inventaris->currentPage() - 1) * $inventaris->perPage() }}</td>
                            <td>{{ $item->nama_perangkat }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->merek }}</td>
                            <td>{{ $item->tahun_pengadaan }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td class="text-end">
                                <a href="{{ route('inventaris.show', $item) }}" class="btn btn-sm btn-outline-info">Lihat</a>
                                <a href="{{ route('inventaris.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('inventaris.destroy', $item) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus data perangkat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data inventaris. Tambah perangkat baru sekarang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $inventaris->links() }}
        </div>
    </div>
</div>
@endsection
