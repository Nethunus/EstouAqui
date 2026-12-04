@extends('administrador.layout')

@section('titulo', 'Definir nova senha')
@if ($valido)
    @section('descricao', 'Use pelo menos 8 caracteres, incluindo uma letra maiúscula e um número.')
@endif

@section('topo')
    @include('administrador.voltar-login')
@endsection

@section('conteudo')
    @if ($valido)
        <form method="post" action="{{ route('administrador.senha.atualizar', ['token' => $token]) }}" novalidate>
            @csrf
            <div class="campo">
                <label for="password">Nova senha</label>
                @include('administrador.campo-senha', ['id' => 'password', 'autocomplete' => 'new-password', 'placeholder' => 'Use pelo menos 8 caracteres'])
            </div>
            <div class="campo">
                <label for="password_confirmation">Confirmar nova senha</label>
                @include('administrador.campo-senha', ['id' => 'password_confirmation', 'autocomplete' => 'new-password', 'placeholder' => 'Repita a nova senha'])
            </div>
            <button class="botao botao-primario" type="submit">
                <x-administrador.icone nome="cadeado" /> Salvar nova senha
            </button>
        </form>
    @else
        <div class="aviso aviso-erro" role="alert">
            <x-administrador.icone nome="erro" />
            <p>Este link é inválido, expirou ou já foi usado.</p>
        </div>
        <a class="botao botao-primario" href="{{ route('administrador.senha.solicitar') }}">Solicitar novo link</a>
    @endif
@endsection
