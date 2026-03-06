<?php

declare(strict_types=1);

use App\Http\Controllers\PacienteController;
use App\Http\Controllers\RequisicaoExameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');

// Requisições
Route::get('/requisicoes/nova', [RequisicaoExameController::class, 'create'])->name('requisicoes.create');
Route::post('/requisicoes', [RequisicaoExameController::class, 'store'])->name('requisicoes.store');
Route::get('/requisicoes/{requisicao}', [RequisicaoExameController::class, 'show'])->name('requisicoes.show');
Route::post('/requisicoes/{requisicao}/upload', [RequisicaoExameController::class, 'uploadLaudo'])->name('requisicoes.upload');
