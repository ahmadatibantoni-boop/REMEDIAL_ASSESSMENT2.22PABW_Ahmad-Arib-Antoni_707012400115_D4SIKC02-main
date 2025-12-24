@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-pencil-square me-2"></i> Edit Vacancy
</h4>

<form method="POST" action="{{ route('lowongan.update',$lowongan->id) }}" class="p-4 bg-light bg-opacity-75 rounded-4 shadow-sm">
    @csrf 
    @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-semibold text-info">
            <i class="bi bi-person-workspace me-1"></i> Position
        </label>
        <input name="posisi" class="form-control shadow-sm rounded-pill" 
               value="{{ old('posisi',$lowongan->posisi) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold text-success">
            <i class="bi bi-buildings me-1"></i> Company
        </label>
        <input name="perusahaan" class="form-control shadow-sm rounded-pill" 
               value="{{ old('perusahaan',$lowongan->perusahaan) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold text-warning">
            <i class="bi bi-geo-alt-fill me-1"></i> Work Location
        </label>
        <input name="lokasi_kerja" class="form-control shadow-sm rounded-pill" 
               value="{{ old('lokasi_kerja',$lowongan->lokasi_kerja) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold text-primary">
            <i class="bi bi-cash-stack me-1"></i> Salary (optional)
        </label>
        <input name="gaji" type="number" class="form-control shadow-sm rounded-pill" 
               value="{{ old('gaji',$lowongan->gaji) }}">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold text-secondary">
            <i class="bi bi-card-text me-1"></i> Description (optional)
        </label>
        <textarea name="deskripsi" class="form-control shadow-sm rounded-4" rows="4">{{ old('deskripsi',$lowongan->deskripsi) }}</textarea>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <button class="btn btn-primary fw-semibold px-4 rounded-pill" type="submit">
            <i class="bi bi-check-circle me-1"></i> Update
        </button>
        <a class="btn btn-outline-secondary px-4 rounded-pill" href="{{ route('lowongan.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</form>
@endsection