<?php
// routes/api.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/siswa/create', [SiswaController::class, 'create']);
    Route::post('/siswa/update', [SiswaController::class, 'update']);
    Route::post('/siswa/delete', [SiswaController::class, 'delete']);

    Route::post('/guru/create', [GuruController::class, 'create']);
    Route::post('/guru/update', [GuruController::class, 'update']);
    Route::post('/guru/delete', [GuruController::class, 'delete']);

    Route::post('/kelas/create', [KelasController::class, 'create']);
    Route::post('/kelas/update', [KelasController::class, 'update']);
    Route::post('/kelas/delete', [KelasController::class, 'delete']);
});

Route::get('/siswa/read', [SiswaController::class, 'read']);
Route::get('/guru/read', [GuruController::class, 'read']);
Route::get('/kelas/read', [KelasController::class, 'read']);
