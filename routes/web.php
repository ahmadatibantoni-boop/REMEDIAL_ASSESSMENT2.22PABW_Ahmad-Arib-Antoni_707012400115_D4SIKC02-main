<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\Admin\LowonganController;
use App\Http\Controllers\Auth\PasswordController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return $user->role === 'admin'
        ? view('admin.dashboard')
        : view('pelamar.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::resource('lamaran', LamaranController::class);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('lowongan', LowonganController::class);

    Route::delete('lowongan/{lowongan}/ajax', [LowonganController::class, 'ajaxDestroy'])
        ->name('admin.lowongan.ajaxDestroy');
});

require __DIR__ . '/auth.php';
