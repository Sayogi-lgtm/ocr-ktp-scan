<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KtpController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [KtpController::class,
    'index']);

Route::post('/upload', [KtpController::class,
    'upload'])->name('ktp.upload');
