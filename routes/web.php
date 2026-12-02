<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/health', [HomeController::class, 'health'])->name('health');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/reserves', [ReservaController::class, 'index'])->name('reserves.index');

Route::middleware('auth')->group(function () {
    Route::post('/reserves', [ReservaController::class, 'store'])->name('reserves.store');
    Route::get('/reserves/{reserva}/editar', [ReservaController::class, 'edit'])->name('reserves.edit');
    Route::patch('/reserves/{reserva}', [ReservaController::class, 'update'])->name('reserves.update');
    Route::delete('/reserves/{reserva}', [ReservaController::class, 'destroy'])->name('reserves.destroy');
});