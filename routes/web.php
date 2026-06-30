<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/login', [AuthController::class, 'Login'])->name('Login');
    Route::post('/register', [AuthController::class, 'Register'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/lista', [ListaController::class, 'index'])->name('lista.index');
    Route::get('/lista/create', [ListaController::class, 'create'])->name('lista.create');
    Route::get('/lista/{id}', [ListaController::class, 'show'])->name('lista.show');
    Route::post('/lista', [ListaController::class, 'store'])->name('lista.store');
    Route::delete('/lista/{id}', [ListaController::class, 'destroy'])->name('lista.destroy');
});
