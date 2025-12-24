@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-pencil-square me-2"></i> Edit Application
</h4>

<form method="POST" action="{{ route('lamaran.update',$lamaran->id) }}" enctype="multipart/form-data">
    @csrf 
    @method('PUT')

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-info">
                <i class="bi bi-briefcase-fill me-1"></i> Job Vacancy
            </label>
            <select name="lowongan_id" class="form-select shadow-sm rounded-2" required>
                @foreach($lowongans as $l)
                    <option value="{{ $l->id }}" @selected(old('lowongan_id',$lamaran->lowongan_id)==$l->id)>
                        {{ $l->posisi }} - {{ $l->perusahaan }} ({{ $l->lokasi_kerja }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-success">
                <i class="bi bi-card-text me-1"></i> Application Description
            </label>
            <textarea name="deskripsi_lamaran" class="form-control shadow-sm rounded-2" rows="4" required>{{ old('deskripsi_lamaran',$lamaran->deskripsi_lamaran) }}</textarea>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <label class="form-label fw-semibold text-warning">
                <i class="bi bi-upload me-1"></i> Upload New CV (optional)
            </label>
            <input type="file" name="cv_file" class="form-control shadow-sm rounded-2" accept=".pdf,.doc,.docx">
            <div class="form-text text-muted">
                If not uploaded, the previous CV will still be used.
            </div>
        </div>
    </div>

    @if($lamaran->cv_file)
    <div class="card border-0 shadow-lg rounded-4 mb-3">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
            <span class="fw-semibold text-secondary">Current CV:</span>
            <a href="{{ asset('storage/'.$lamaran->cv_file) }}" target="_blank" class="btn btn-sm btn-outline-secondary ms-2">
                <i class="bi bi-file-earmark-pdf me-1"></i> View CV
            </a>
        </div>
    </div>
    @endif

    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 bg-light bg-opacity-75 rounded-3 d-flex gap-2 justify-content-end">
            <button class="btn btn-primary fw-semibold px-4" type="submit">
                <i class="bi bi-check-circle me-1"></i> Update
            </button>
            <a class="btn btn-outline-secondary px-4" href="{{ route('lamaran.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</form>
@endsection