@extends('administrador.layout')

@section('titulo', 'Recuperar senha')
@section('descricao', 'Informe seu e-mail institucional cadastrado. Enviaremos um link temporário para você definir uma nova senha.')

@section('topo')
    @include('administrador.voltar-login')
@endsection

@section('conteudo')
    @if (session('recuperacao_solicitada'))
        <div class="acoes">
            <div class="aviso aviso-sucesso" role="status">
                <x-administrador.icone nome="sucesso" />
                <div>
                    <strong>Solicitação recebida</strong>
                    <p>Se houver uma conta ativa com esse e-mail, você receberá as instruções de redefinição. O link expira em 30 minutos.</p>
                </div>
            </div>
            <a class="botao botao-secundario" href="{{ route('administrador.senha.solicitar') }}">
                <x-administrador.icone nome="repetir" /> Informar outro e-mail
            </a>
        </div>
    @else
        <form method="post" action="{{ route('administrador.senha.enviar') }}" novalidate>
            @csrf
            @include('administrador.campo-email', ['autocomplete' => 'email'])
            <button class="botao botao-primario" type="submit">
                <x-administrador.icone nome="enviar" /> Enviar link de recuperação
            </button>
        </form>
    @endif
@endsection
