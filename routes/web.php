<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\PrakerinController;
use App\Http\Controllers\KerjaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\DashboardController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::get('/magang', function () {
    return view('magang.index');
});

Route::get('/prakerin', function () {
    return view('prakerin.index');
});

Route::get('/kerja', function () {
    return view('kerja.index');
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/team', function () {
    return view('team.index');
});

Route::get('/portofolio', function () {
    return view('portofolio.index');
});

Route::resource('magang', MagangController::class);
Route::resource('prakerin', PrakerinController::class);
Route::resource('kerja', KerjaController::class);
Route::resource('team', TeamController::class);
Route::resource('portofolio', PortofolioController::class);