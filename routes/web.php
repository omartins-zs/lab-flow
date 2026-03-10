<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExameController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\RequisicaoExameController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rota de Login (Acessível sem login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rotas do Sistema (Protegidas)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Pacientes
    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes/{paciente}', [PacienteController::class, 'show'])->name('pacientes.show');

    // Exames
    Route::get('/exames', [ExameController::class, 'index'])->name('exames.index');
    Route::post('/exames', [ExameController::class, 'store'])->name('exames.store');

    // Equipe/Usuários
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');

    // Requisições
    Route::get('/requisicoes/nova', [RequisicaoExameController::class, 'create'])->name('requisicoes.create');
    Route::post('/requisicoes', [RequisicaoExameController::class, 'store'])->name('requisicoes.store');
    Route::get('/requisicoes/{requisicao}', [RequisicaoExameController::class, 'show'])->name('requisicoes.show');
    Route::post('/requisicoes/{requisicao}/upload', [RequisicaoExameController::class, 'uploadLaudo'])->name('requisicoes.upload');

    // Perfil e Configurações
    Route::get('/perfil', [\App\Http\Controllers\PerfilController::class, 'index'])->name('perfil.index');
    Route::post('/perfil', [\App\Http\Controllers\PerfilController::class, 'update'])->name('perfil.update');

    Route::get('/configuracoes', [\App\Http\Controllers\ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::post('/configuracoes', [\App\Http\Controllers\ConfiguracaoController::class, 'update'])->name('configuracoes.update');
});
