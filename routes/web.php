<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosaWebController;

// Rute untuk halaman utama (menampilkan form gejala)
Route::get('/', [DiagnosaWebController::class, 'index']);

// Rute untuk memproses perhitungan Teorema Bayes
Route::post('/hitung-diagnosa', [DiagnosaWebController::class, 'hitung'])->name('diagnosa.hitung');