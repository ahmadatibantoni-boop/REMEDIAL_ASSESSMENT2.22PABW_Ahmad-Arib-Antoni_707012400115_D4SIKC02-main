@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-danger d-flex align-items-center">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
</h4>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-4 bg-light bg-opacity-75 rounded-3 text-center">
        <p class="mb-4 text-muted">
            Anda dapat mengelola lowongan dan memantau lamaran pelamar dengan mudah dan cepat.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="/admin/lowongan" class="btn btn-primary fw-semibold px-4">
                <i class="bi bi-briefcase-fill me-1"></i> Kelola Lowongan
            </a>
            <a href="/lamaran" class="btn btn-outline-primary fw-semibold px-4">
                <i class="bi bi-file-earmark-text me-1"></i> Lihat Semua Lamaran
            </a>
        </div>
    </div>
</div>
@endsection