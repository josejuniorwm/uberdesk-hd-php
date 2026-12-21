<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChamadoController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Redireciona a raiz "/" para o dashboard (sem login, o middleware 'auth' manda pro /login)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Rotas acessíveis apenas para visitantes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rotas protegidas (exigem usuário autenticado)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chamados/novo', [ChamadoController::class, 'create'])->name('chamados.create');
    Route::post('chamados', [ChamadoController::class, 'store'])->name('chamados.store');
    Route::get('/chamados', [ChamadoController::class, 'index'])->name('chamados.index');
    Route::get('/chamados/novo', [ChamadoController::class, 'create'])->name('chamados.create');
    Route::post('/chamados', [ChamadoController::class, 'store'])->name('chamados.store');
    Route::get('/chamados/{chamado}', [ChamadoController::class, 'show'])->name('chamados.show');
    Route::post('/chamados/{chamado}/interacoes', [ChamadoController::class, 'responder'])->name('chamados.responder');
    // Reabre um chamado que está fechado (chama o método reabrir do ChamadoController)
    Route::patch('/chamados/{chamado}/reabrir', [ChamadoController::class, 'reabrir'])
        ->name('chamados.reabrir');
    
    // Atribui ou troca o técnico responsável pelo chamado (chama o método atribuir do ChamadoController)
    Route::patch('/chamados/{chamado}/atribuir', [ChamadoController::class,'atribuir'])
        ->name('chamados.atribuir');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});