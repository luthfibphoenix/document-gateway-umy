<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\FakultasController;

Route::get('/ping', fn() => "API Alive")->name('api.ping');



Route::prefix('documents')->group(function () {
    Route::post('/aktif', [StudentController::class, 'createAktif'])->name('documents.aktif');
    Route::post('/izin', [StudentController::class, 'createIzin'])->name('documents.izin');
    Route::get('/', [StudentController::class, 'list'])->name('documents.list');
});



Route::prefix('prodi/documents')->group(function () {
    Route::post('{id}/approve', [ProdiController::class, 'approve'])->name('prodi.approve');
    Route::post('{id}/reject', [ProdiController::class, 'reject'])->name('prodi.reject');
});


Route::prefix('fakultas/documents')->group(function () {
    Route::post('{id}/approve', [FakultasController::class, 'approve'])->name('fakultas.approve');
    Route::post('{id}/reject', [FakultasController::class, 'reject'])->name('fakultas.reject');
});
