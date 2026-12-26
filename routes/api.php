<?php

use App\Http\Controllers\Api\V1\ReservasiController;
use App\Http\Controllers\Api\V1\SayaController;
use Illuminate\Support\Facades\Route;

// Awalan /api ditambahkan otomatis oleh Laravel; /v1 adalah versi MAJOR kontrak.
Route::prefix('v1')
    ->middleware(['jwt', 'throttle:api'])
    ->group(function () {
        // Identitas pelaku dari token aktif
        Route::get('/saya', [SayaController::class, 'show']);

        // Endpoint baca membutuhkan scope antrean:baca
        Route::middleware('scope:antrean:baca')->group(function () {
            Route::get('/slot', [ReservasiController::class, 'slot']);
            Route::get('/reservasi', [ReservasiController::class, 'index']);
            Route::get('/reservasi/{reservasi:kode}', [ReservasiController::class, 'show']);
        });

        // Endpoint tulis membutuhkan scope antrean:tulis
        Route::middleware('scope:antrean:tulis')->group(function () {
            Route::post('/reservasi', [ReservasiController::class, 'tahan']);
            Route::post('/reservasi/{reservasi:kode}/selesaikan', [ReservasiController::class, 'selesaikan']);
        });
    });
