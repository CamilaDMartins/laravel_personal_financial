<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', [LoginController::class, 'index'])->name('login');

// Rota para processar os dados enviados pelo formulário (opcional, mas necessária para logar)
Route::post('/', [LoginController::class, 'login'])->name('login');

Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');

