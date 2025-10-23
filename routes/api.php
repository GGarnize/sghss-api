<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfissionalController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\ProntuarioController;
use App\Http\Controllers\ReceitaController;
use App\Http\Controllers\LogsController;
use App\Models\User;

Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

/**
 * Rotas autenticadas
 */
Route::get('/teste', function () {
    return User::all();
});
Route::middleware(['auth:sanctum', 'auditoria'])->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Apenas admin pode cadastrar usuário via API
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('role:admin')
        ->name('auth.register');

    // Pacientes
    Route::apiResource('pacientes', PacienteController::class)
        ->parameters(['pacientes' => 'paciente'])
        ->middleware('role:admin,profissional');

    // Profissionais (somente admin)
    Route::apiResource('profissionais', ProfissionalController::class)
        ->parameters(['profissionais' => 'profissional'])
        ->middleware('role:admin');

    // Consultas (admin, profissional e paciente — paciente vê as próprias)
    Route::apiResource('consultas', ConsultaController::class)
        ->parameters(['consultas' => 'consulta']);

    // Prontuários (somente profissional da consulta e paciente envolvido para leitura)
    Route::post('/prontuarios', [ProntuarioController::class, 'store'])
        ->middleware('role:profissional');
    Route::get('/prontuarios/{consulta}', [ProntuarioController::class, 'show']);

    // Receitas (profissional emite; paciente e profissional consultam)
    Route::apiResource('receitas', ReceitaController::class)
        ->only(['index','store','show'])
        ->parameters(['receitas' => 'receita']);

    // Logs (somente admin)
    Route::get('/logs', [LogsController::class, 'index'])->middleware('role:admin');
});


