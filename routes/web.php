<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [VendasController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/vendas', [VendasController::class, 'create'])->name('dashboard.vendas');
    Route::post('/dashboard/vendas', [VendasController::class, 'store'])->name('dashboard.vendas.store');
    Route::get('/dashboard/vendas/{venda}/edit', [VendasController::class, 'edit'])->name('dashboard.vendas.edit');
    Route::patch('/dashboard/vendas/{venda}', [VendasController::class, 'update'])->name('dashboard.vendas.update');
    Route::delete('/dashboard/vendas/{venda}', [VendasController::class, 'destroy'])->name('dashboard.vendas.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
