@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-pencil-square me-2"></i> Edit Lowongan
</h4>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
        <form method="POST" action="{{ route('lowongan.update',$lowongan->id) }}">
            @csrf 
            @method('PUT')

            <div class="mb-3 p-3 rounded-3 bg-info bg-opacity-10">
                <label class="form-label fw-semibold text-info">
                    <i class="bi bi-person-workspace me-1"></i> Posisi
                </label>
                <input name="posisi" class="form-control shadow-sm rounded-2" 
                       value="{{ old('posisi',$lowongan->posisi) }}" required>
            </div>

            <div class="mb-3 p-3 rounded-3 bg-success bg-opacity-10">
                <label class="form-label fw-semibold text-success">
                    <i class="bi bi-buildings me-1"></i> Perusahaan
                </label>
                <input name="perusahaan" class="form-control shadow-sm rounded-2" 
                       value="{{ old('perusahaan',$lowongan->perusahaan) }}" required>
            </div>

            <div class="mb-3 p-3 rounded-3 bg-warning bg-opacity-10">
                <label class="form-label fw-semibold text-warning">
                    <i class="bi bi-geo-alt-fill me-1"></i> Lokasi Kerja
                </label>
                <input name="lokasi_kerja" class="form-control shadow-sm rounded-2" 
                       value="{{ old('lokasi_kerja',$lowongan->lokasi_kerja) }}" required>
            </div>

            <div class="mb-3 p-3 rounded-3 bg-primary bg-opacity-10">
                <label class="form-label fw-semibold text-primary">
                    <i class="bi bi-cash-stack me-1"></i> Gaji (opsional)
                </label>
                <input name="gaji" type="number" class="form-control shadow-sm rounded-2" 
                       value="{{ old('gaji',$lowongan->gaji) }}">
            </div>

            <div class="mb-4 p-3 rounded-3 bg-secondary bg-opacity-10">
                <label class="form-label fw-semibold text-secondary">
                    <i class="bi bi-card-text me-1"></i> Deskripsi (opsional)
                </label>
                <textarea name="deskripsi" class="form-control shadow-sm rounded-2" rows="4">{{ old('deskripsi',$lowongan->deskripsi) }}</textarea>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button class="btn btn-primary fw-semibold px-4" type="submit">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
                <a class="btn btn-outline-secondary px-4" href="{{ route('lowongan.index') }}">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection