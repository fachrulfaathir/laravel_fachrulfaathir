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
    Route::post('/rumah-sakit', [RumahSakitController::class, 'store'])->name('rumah-sakit.store');
    Route::put('/rumah-sakit/{id}', [RumahSakitController::class, 'update'])->name('rumah-sakit.update');
    Route::delete('/rumah-sakit/{id}', [RumahSakitController::class, 'destroy'])->name('rumah-sakit.destroy');

    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
});
