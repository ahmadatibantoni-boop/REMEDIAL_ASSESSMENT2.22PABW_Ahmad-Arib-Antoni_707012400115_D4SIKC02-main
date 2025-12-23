@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-pencil-square me-2"></i> Edit Lamaran
</h4>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
        <form method="POST" action="{{ route('lamaran.update',$lamaran->id) }}" enctype="multipart/form-data">
            @csrf 
            @method('PUT')

            <div class="mb-3 p-3 rounded-3 bg-info bg-opacity-10">
                <label class="form-label fw-semibold text-info">
                    <i class="bi bi-briefcase-fill me-1"></i> Lowongan Pekerjaan
                </label>
                <select name="lowongan_id" class="form-select shadow-sm rounded-2" required>
                    @foreach($lowongans as $l)
                        <option value="{{ $l->id }}" @selected(old('lowongan_id',$lamaran->lowongan_id)==$l->id)>
                            {{ $l->posisi }} - {{ $l->perusahaan }} ({{ $l->lokasi_kerja }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3 p-3 rounded-3 bg-success bg-opacity-10">
                <label class="form-label fw-semibold text-success">
                    <i class="bi bi-card-text me-1"></i> Deskripsi Lamaran
                </label>
                <textarea name="deskripsi_lamaran" class="form-control shadow-sm rounded-2" rows="4" required>
                    {{ old('deskripsi_lamaran',$lamaran->deskripsi_lamaran) }}
                </textarea>
            </div>

            <div class="mb-3 p-3 rounded-3 bg-warning bg-opacity-10">
                <label class="form-label fw-semibold text-warning">
                    <i class="bi bi-upload me-1"></i> Upload CV Baru (opsional)
                </label>
                <input type="file" name="cv_file" class="form-control shadow-sm rounded-2" accept=".pdf,.doc,.docx">
                <div class="form-text text-muted">
                    Jika tidak upload, CV sebelumnya tetap digunakan.
                </div>
            </div>

            @if($lamaran->cv_file)
            <div class="mb-4 p-3 rounded-3 bg-secondary bg-opacity-10">
                <span class="fw-semibold text-secondary">CV saat ini:</span>
                <a href="{{ asset('storage/'.$lamaran->cv_file) }}" target="_blank" class="btn btn-sm btn-outline-secondary ms-2">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Lihat CV
                </a>
            </div>
            @endif

            <div class="d-flex gap-2 justify-content-end">
                <button class="btn btn-primary fw-semibold px-4" type="submit">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
                <a class="btn btn-outline-secondary px-4" href="{{ route('lamaran.index') }}">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection