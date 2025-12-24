@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-pencil-square me-2"></i> Create Application
</h4>

<form method="POST" action="{{ route('lamaran.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-info">
                <i class="bi bi-briefcase-fill me-1"></i> Job Vacancy
            </label>
            @if($lowongans->isEmpty())
                <div class="alert alert-warning mb-0">
                    No vacancies available yet
                </div>
            @else
                <select name="lowongan_id" class="form-select shadow-sm rounded-2" required>
                    <option value="" disabled {{ old('lowongan_id') ? '' : 'selected' }}>
                        -- Select vacancy --
                    </option>
                    @foreach($lowongans as $l)
                        <option value="{{ $l->id }}" {{ old('lowongan_id') == $l->id ? 'selected' : '' }}>
                            {{ $l->posisi }} - {{ $l->perusahaan }} ({{ $l->lokasi_kerja }})
                        </option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-success">
                <i class="bi bi-card-text me-1"></i> Application Description
            </label>
            <textarea name="deskripsi_lamaran" class="form-control shadow-sm rounded-2" rows="4" required>{{ old('deskripsi_lamaran') }}</textarea>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-warning">
                <i class="bi bi-upload me-1"></i> Upload CV (PDF/DOC/DOCX)
            </label>
            <input type="file" name="cv_file" class="form-control shadow-sm rounded-2" accept=".pdf,.doc,.docx" required>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3 d-flex gap-2 justify-content-end">
            <button class="btn btn-primary fw-semibold px-4" type="submit" {{ $lowongans->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-send-check me-1"></i> Submit Application
            </button>
            <a class="btn btn-outline-secondary px-4" href="{{ route('lamaran.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</form>
@endsection