<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();


Route::middleware('auth')->group(function () {
    Route::get('/rumah-sakit', [RumahSakitController::class, 'index'])->name('rumah-sakit.index');
    Route::get('/rumah-sakit/create', [RumahSakitController::class, 'create'])->name('rumah-sakit.create');
    Route::get('/rumah-sakit/{id}/edit', [RumahSakitController::class, 'edit'])->name('rumah-sakit.edit');
    Route::post('/rumah-sakit', [RumahSakitController::class, 'store'])->name('rumah-sakit.store');
    Route::put('/rumah-sakit/{id}', [RumahSakitController::class, 'update'])->name('rumah-sakit.update');
    Route::delete('/rumah-sakit/{id}', [RumahSakitController::class, 'destroy'])->name('rumah-sakit.destroy');
    Route::get('/rumah-sakit/{id}', [RumahSakitController::class, 'show'])->name('rumah-sakit.show');

    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::get('/pasien/{id}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
    Route::get('/pasien/{id}', [PasienController::class, 'show'])->name('pasien.show');

});
