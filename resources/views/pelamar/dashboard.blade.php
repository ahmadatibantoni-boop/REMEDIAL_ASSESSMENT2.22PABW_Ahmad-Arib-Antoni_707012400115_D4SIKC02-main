@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        
        <div class="col-md-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body text-center bg-primary bg-opacity-10 rounded-3">
                    <h3 class="fw-bold text-primary mb-2">
                        <i class="bi bi-person-circle me-2"></i> Dashboard Pelamar
                    </h3>
                    <p class="text-muted mb-4">
                        Selamat datang! Kelola lamaran pekerjaanmu dengan mudah dan cepat.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow">
                <div class="card-body d-flex flex-column align-items-center text-center bg-info bg-opacity-10 rounded-3">
                    <div class="p-3 bg-primary bg-opacity-25 rounded-circle mb-3">
                        <i class="bi bi-file-earmark-text text-primary fs-2"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-primary">Lamaran Saya</h5>
                    <p class="text-muted mb-3">Lihat semua lamaran yang sudah kamu kirim.</p>
                    <a href="/lamaran" class="btn btn-primary w-75">
                        <i class="bi bi-eye me-1"></i> Lihat Lamaran
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow">
                <div class="card-body d-flex flex-column align-items-center text-center bg-success bg-opacity-10 rounded-3">
                    <div class="p-3 bg-success bg-opacity-25 rounded-circle mb-3">
                        <i class="bi bi-plus-circle text-success fs-2"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-success">Buat Lamaran</h5>
                    <p class="text-muted mb-3">Kirim lamaran baru untuk pekerjaan impianmu.</p>
                    <a href="/lamaran/create" class="btn btn-outline-success w-75">
                        <i class="bi bi-send me-1"></i> Buat Lamaran
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow">
                <div class="card-body d-flex flex-column align-items-center text-center bg-warning bg-opacity-10 rounded-3">
                    <div class="p-3 bg-warning bg-opacity-25 rounded-circle mb-3">
                        <i class="bi bi-bar-chart-line text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-warning">Statistik</h5>
                    <p class="text-muted mb-3">Lihat jumlah lamaran dan lowongan terbaru.</p>
                    <a href="/statistik" class="btn btn-outline-warning w-75">
                        <i class="bi bi-graph-up-arrow me-1"></i> Lihat Statistik
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow">
                <div class="card-body d-flex flex-column align-items-center text-center bg-danger bg-opacity-10 rounded-3">
                    <div class="p-3 bg-danger bg-opacity-25 rounded-circle mb-3">
                        <i class="bi bi-bell-fill text-danger fs-2"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-danger">Notifikasi</h5>
                    <p class="text-muted mb-3">Tetap update dengan informasi terbaru.</p>
                    <a href="/notifikasi" class="btn btn-outline-danger w-75">
                        <i class="bi bi-bell me-1"></i> Lihat Notifikasi
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection