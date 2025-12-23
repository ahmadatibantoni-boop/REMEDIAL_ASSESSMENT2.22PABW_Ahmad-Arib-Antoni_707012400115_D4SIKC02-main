<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LamaranApiController;
use App\Http\Controllers\Api\AuthController;

Route::get('/ping', function () {
    return response()->json(['ok' => true]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/lamaran', [LamaranApiController::class, 'index']);
    Route::post('/lamaran', [LamaranApiController::class, 'store']);
    Route::get('/lamaran/{lamaran}', [LamaranApiController::class, 'show']);
    Route::put('/lamaran/{lamaran}', [LamaranApiController::class, 'update']);
    Route::delete('/lamaran/{lamaran}', [LamaranApiController::class, 'destroy']);
});
