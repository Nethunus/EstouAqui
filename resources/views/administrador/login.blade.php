@extends('administrador.layout')

@section('titulo', 'Acesso do administrador')
@section('descricao', 'Entre com seu e-mail institucional para gerenciar eventos, atividades e relatórios.')

@section('topo')
    <a class="voltar voltar-inicio" href="{{ url('/') }}">
        <x-administrador.icone nome="voltar" /> Voltar ao início
    </a>
@endsection

@section('conteudo')
    @if (session('senha_redefinida'))
        <div class="aviso aviso-sucesso" role="status">
            <x-administrador.icone nome="sucesso" />
            <p>Senha definida. Entre com seu e-mail e sua nova senha.</p>
        </div>
    @endif

    <form method="post" action="{{ route('administrador.login') }}" novalidate>
        @csrf
        @include('administrador.campo-email', ['autocomplete' => 'username'])

        <div class="campo">
            <div class="campo-rotulo">
                <label for="password">Senha</label>
                <a href="{{ route('administrador.senha.solicitar') }}">Esqueci a senha</a>
            </div>
            @include('administrador.campo-senha', ['id' => 'password', 'autocomplete' => 'current-password', 'placeholder' => 'Digite sua senha'])
        </div>

        <label class="lembrar">
            <input type="checkbox" name="lembrar" value="1" @checked(old('lembrar'))>
            Manter sessão ativa neste navegador
        </label>

        <button class="botao botao-primario" type="submit">
            <x-administrador.icone nome="entrar" /> Entrar no painel
        </button>
    </form>

    <div class="cartao-rodape">
        <span>Precisa de acesso?</span><span>Solicite a um administrador.</span>
    </div>
@endsection
