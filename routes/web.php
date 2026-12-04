<?php

use App\Http\Controllers\CadastroEventoController;
use App\Http\Controllers\GerenciamentoAdministradoresController;
use App\Http\Controllers\RecuperacaoSenhaAdministradorController;
use App\Http\Controllers\SessaoAdministradorController;
use App\Http\Controllers\TrocaSenhaAdministradorController;
use App\Http\Middleware\AdministradorAtivo;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('administrador')->group(function () {
    Route::get('/', [SessaoAdministradorController::class, 'criar'])->name('login');
    Route::post('/', [SessaoAdministradorController::class, 'armazenar'])
        ->middleware('throttle:login-administrador')->name('administrador.login');

    Route::get('esqueci-a-senha', [RecuperacaoSenhaAdministradorController::class, 'criar'])
        ->name('administrador.senha.solicitar');
    Route::post('esqueci-a-senha', [RecuperacaoSenhaAdministradorController::class, 'enviar'])
        ->middleware('throttle:recuperacao-administrador')->name('administrador.senha.enviar');
    Route::get('redefinir-senha/{token}', [RecuperacaoSenhaAdministradorController::class, 'editar'])
        ->where('token', '[a-f0-9]{64}')->name('administrador.senha.redefinir');
    Route::post('redefinir-senha/{token}', [RecuperacaoSenhaAdministradorController::class, 'atualizar'])
        ->where('token', '[a-f0-9]{64}')->middleware('throttle:recuperacao-administrador')->name('administrador.senha.atualizar');

    Route::middleware(['auth', 'auth.session', AdministradorAtivo::class])->group(function () {
        Route::view('painel', 'administrador.painel')->name('administrador.painel');
        Route::prefix('eventos')->name('administrador.eventos.')->controller(CadastroEventoController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('criar', 'criar')->name('criar');
            Route::post('/', 'armazenar')->name('armazenar');
            Route::get('{evento}/editar', 'editar')->whereNumber('evento')->name('editar');
            Route::get('{evento}/imagem', 'imagem')->whereNumber('evento')->name('imagem');
            Route::get('{evento}/excluir', 'confirmarExclusao')->whereNumber('evento')->name('excluir');
            Route::patch('{evento}', 'atualizar')->whereNumber('evento')->name('atualizar');
            Route::delete('{evento}', 'destruir')->whereNumber('evento')->name('destruir');
        });
        Route::post('sair', [SessaoAdministradorController::class, 'destruir'])->name('administrador.sair');
        Route::get('trocar-senha', [TrocaSenhaAdministradorController::class, 'editar'])->name('administrador.senha.trocar');
        Route::patch('trocar-senha', [TrocaSenhaAdministradorController::class, 'atualizar'])
            ->middleware('throttle:troca-senha-administrador')->name('administrador.senha.alterar');

        Route::prefix('administradores')->name('administrador.gerenciamento.')->controller(GerenciamentoAdministradoresController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'armazenar')->name('armazenar');
            Route::get('{administrador}/editar', 'index')->whereNumber('administrador')->name('editar');
            Route::patch('{administrador}', 'atualizar')->whereNumber('administrador')->name('atualizar');
            Route::patch('{administrador}/status', 'status')->whereNumber('administrador')->name('status');
            Route::post('{administrador}/redefinicao', 'redefinicao')->whereNumber('administrador')
                ->middleware('throttle:recuperacao-administrador')->name('redefinicao');
        });
    });
});
