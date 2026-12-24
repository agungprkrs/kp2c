<?php

use App\Http\Controllers\CctvController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda');
Route::get('/pantau', [CctvController::class, 'index']);
Route::get('/status', [CctvController::class, 'status']);
