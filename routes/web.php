<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PenjualController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', function() { return view('auth.register'); })->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes Pelanggan
Route::middleware(['role:pelanggan'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('pelanggan.menu');
});

// Routes Penjual
Route::middleware(['role:penjual'])->group(function () {
    Route::get('/penjual/dashboard', [PenjualController::class, 'dashboard'])->name('penjual.dashboard');
    Route::post('/penjual/status/{id}', [PenjualController::class, 'ubahStatus'])->name('penjual.status');
    Route::get('/penjual/menu', [PenjualController::class, 'kelolaMenu'])->name('penjual.menu');
    Route::post('/penjual/menu/{id}/toggle', [PenjualController::class, 'toggleMenu'])->name('penjual.menu.toggle');
});
