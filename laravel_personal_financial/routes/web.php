<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TesteController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\ReportController;

Route::get('/', [LoginController::class, 'index'])->name('login');

// Rota para processar os dados enviados pelo formulário (opcional, mas necessária para logar)
Route::post('/', [LoginController::class, 'login'])->name('login');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('/teste', [TesteController::class, 'teste'])->name('teste');

Route::get('/income', [IncomeController::class, 'income'])->name('income');
Route::get('/income-create', [IncomeController::class, 'incomeCreate'])->name('income-create');

Route::get('/expense', [ExpenseController::class, 'expense'])->name('expense');
Route::get('/expense-create', [IncomeController::class, 'expenseCreate'])->name('expense-create');

Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
    Route::get('/income', 'incomeReport')->name('income');
    Route::get('/expense', 'expenseReport')->name('expense');
    Route::get('/balance', 'balanceReport')->name('balance');
});



