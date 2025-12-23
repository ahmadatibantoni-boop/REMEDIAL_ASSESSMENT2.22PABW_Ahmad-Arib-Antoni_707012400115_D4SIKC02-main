@extends('layouts.main')

@section('content')
<h4 class="mb-4 fw-bold text-primary d-flex align-items-center">
    <i class="bi bi-file-earmark-person me-2"></i> Detail Lamaran
</h4>

<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-4 bg-light bg-opacity-75 rounded-3">
        
        <div class="mb-3 p-3 rounded-3 bg-primary bg-opacity-10">
            <div class="text-muted small">Lowongan</div>
            <div class="fw-semibold text-primary">
                {{ $lamaran->lowongan?->posisi }} - {{ $lamaran->lowongan?->perusahaan }}
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="mb-3 p-3 rounded-3 bg-info bg-opacity-10">
            <div class="text-muted small">Pelamar</div>
            <div class="fw-semibold text-info">
                <i class="bi bi-person-circle me-1"></i> {{ $lamaran->user?->name }} 
                <span class="text-secondary">({{ $lamaran->user?->email }})</span>
            </div>
        </div>
        @endif

        <div class="mb-3 p-3 rounded-3 bg-success bg-opacity-10">
            <div class="text-muted small">Deskripsi</div>
            <div class="fw-normal text-dark">
                {{ $lamaran->deskripsi_lamaran }}
            </div>
        </div>

        <div class="mb-4 p-3 rounded-3 bg-warning bg-opacity-10">
            <div class="text-muted small">CV</div>
            @if($lamaran->cv_file)
            <a href="{{ asset('storage/'.$lamaran->cv_file) }}" target="_blank" 
               class="btn btn-sm btn-outline-warning mt-2">
                <i class="bi bi-file-earmark-pdf me-1"></i> Lihat CV
            </a>
            @else
            <span class="text-muted">Tidak ada CV</span>
            @endif
        </div>

        <div class="text-end">
            <a class="btn btn-outline-secondary px-4" href="{{ route('lamaran.index') }}">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection