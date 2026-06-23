<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/diagnosa', [DiagnosaController::class, 'index']);
Route::post('/diagnosa/hitung', [DiagnosaController::class, 'hitung'])->name('diagnosa.hitung');
Route::get('/diagnosa/reset', [DiagnosaController::class, 'reset'])->name('diagnosa.reset');