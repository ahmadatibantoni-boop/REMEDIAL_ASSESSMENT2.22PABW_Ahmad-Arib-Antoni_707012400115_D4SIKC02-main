@extends('layouts.main')

@section('content')
<h4 class="mb-3">Tambah Lowongan</h4>

<form method="POST" action="{{ route('lowongan.store') }}" class="card p-4">
    @csrf

    <div class="mb-3">
        <label class="form-label">Posisi</label>
        <input name="posisi" class="form-control" value="{{ old('posisi') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Perusahaan</label>
        <input name="perusahaan" class="form-control" value="{{ old('perusahaan') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Lokasi Kerja</label>
        <input name="lokasi_kerja" class="form-control" value="{{ old('lokasi_kerja') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Gaji (opsional)</label>
        <input name="gaji" type="number" class="form-control" value="{{ old('gaji') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi (opsional)</label>
        <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('lowongan.index') }}">Kembali</a>
    </div>
</form>
@endsection