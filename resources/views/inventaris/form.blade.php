<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Perangkat</label>
        <input type="text" name="nama_perangkat" value="{{ old('nama_perangkat', $inventari->nama_perangkat ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis</label>
        <input type="text" name="jenis" value="{{ old('jenis', $inventari->jenis ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Merek</label>
        <input type="text" name="merek" value="{{ old('merek', $inventari->merek ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tahun Pengadaan</label>
        <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', $inventari->tahun_pengadaan ?? '') }}" class="form-control" min="1900" max="{{ date('Y') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-select" required>
            @php $kondisi = old('kondisi', $inventari->kondisi ?? ''); @endphp
            <option value="">Pilih kondisi</option>
            <option value="Baik" {{ $kondisi === 'Baik' ? 'selected' : '' }}>Baik</option>
            <option value="Kurang Baik" {{ $kondisi === 'Kurang Baik' ? 'selected' : '' }}>Kurang Baik</option>
            <option value="Rusak" {{ $kondisi === 'Rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" value="{{ old('jumlah', $inventari->jumlah ?? 1) }}" class="form-control" min="1" required>
    </div>
</div>
