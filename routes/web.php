<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClienteController;  // <-- importa o controller
use App\Http\Controllers\DashboardController; // importando o controller do dashboard
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecebimentoController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});

// Atualiza a rota do dashboard para usar o controller e middleware
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rotas CRUD de clientes
    Route::resource('clientes', ClienteController::class);
});

// Rota de teste
Route::get('/teste', function () {
    return 'Rota teste funcionando!';
});

Route::resource('vendas', App\Http\Controllers\VendaController::class);

Route::resource('recebimentos', RecebimentoController::class)->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::resource('users', UserController::class);
});




require __DIR__.'/auth.php';
