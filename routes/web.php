<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return "Hello World";
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
