<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\PengaduanController;


Route::get(
    '/',
    fn() => Auth::check()
        ? redirect()->route('home')
        : redirect()->route('login')
);

Auth::routes();

Route::get('/masyarakat', [MasyarakatController::class, 'index']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

Route::resource('masyarakat', MasyarakatController::class)
    ->middleware('auth');

Route::resource('pengaduan', PengaduanController::class)
    ->middleware('auth');
