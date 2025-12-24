@extends('layouts.main')

@section('content')
<h4 class="mb-3">Add Vacancy</h4>

<form method="POST" action="{{ route('lowongan.store') }}" class="p-4 bg-light bg-opacity-75 rounded-4 shadow-sm">
    @csrf

    <div class="mb-3">
        <label class="form-label">Position</label>
        <input name="posisi" class="form-control rounded-pill shadow-sm" value="{{ old('posisi') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Company</label>
        <input name="perusahaan" class="form-control rounded-pill shadow-sm" value="{{ old('perusahaan') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Work Location</label>
        <input name="lokasi_kerja" class="form-control rounded-pill shadow-sm" value="{{ old('lokasi_kerja') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Salary (optional)</label>
        <input name="gaji" type="number" class="form-control rounded-pill shadow-sm" value="{{ old('gaji') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description (optional)</label>
        <textarea name="deskripsi" class="form-control rounded-4 shadow-sm" rows="4">{{ old('deskripsi') }}</textarea>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary rounded-pill px-4 fw-semibold" type="submit">Save</button>
        <a class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" href="{{ route('lowongan.index') }}">Back</a>
    </div>
</form>
@endsection