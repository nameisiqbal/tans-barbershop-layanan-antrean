<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::view('/login', 'auth.login')->name('login');
Route::view('/pemesanan', 'layanan.pemesanan')->name('pemesanan');
Route::view('/riwayat', 'layanan.riwayat')->name('riwayat');
