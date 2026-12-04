<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'index'])->name('beranda');
Route::get('/guru', [JurusanController::class, 'guru'])->name('guru');
Route::get('/about', [JurusanController::class, 'about'])->name('about');
