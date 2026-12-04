@extends('administrador.estrutura')

@section('titulo', 'Trocar senha')

@push('scripts')
    <script src="{{ asset('administrador.js') }}" defer></script>
@endpush

@section('conteudo')
    <div class="troca-senha">
        <a class="voltar" href="{{ route('administrador.painel') }}">
            <x-administrador.icone nome="voltar" /> Voltar ao painel
        </a>

        <section class="cartao" aria-labelledby="titulo">
            <div>
                <h1 id="titulo">Trocar senha</h1>
                <p class="descricao">Defina uma nova senha de acesso para <strong>{{ auth()->user()->email }}</strong>.</p>
            </div>

            @include('administrador.erros-formulario')

            <form method="post" action="{{ route('administrador.senha.alterar') }}">
                @csrf
                @method('PATCH')
                <div class="campo">
                    <label for="current_password">Senha atual</label>
                    @include('administrador.campo-senha', [
                        'id' => 'current_password', 'autocomplete' => 'current-password',
                        'placeholder' => 'Digite sua senha atual', 'rotuloVisibilidade' => 'Mostrar senha atual',
                    ])
                </div>
                <div class="campo">
                    <label for="password">Nova senha</label>
                    @include('administrador.campo-senha', [
                        'id' => 'password', 'autocomplete' => 'new-password',
                        'placeholder' => 'Mínimo 8 caracteres', 'rotuloVisibilidade' => 'Mostrar nova senha',
                        'descricaoSenha' => 'requisitos-senha',
                    ])
                </div>
                <div class="campo">
                    <label for="password_confirmation">Confirmar nova senha</label>
                    @include('administrador.campo-senha', [
                        'id' => 'password_confirmation', 'autocomplete' => 'new-password',
                        'placeholder' => 'Repita a nova senha', 'rotuloVisibilidade' => 'Mostrar confirmação de senha',
                    ])
                </div>

                <div class="requisitos-senha" id="requisitos-senha" data-requisitos-senha>
                    <strong>Requisitos da senha</strong>
                    <ul>
                        <li data-requisito="tamanho"><x-administrador.icone nome="sucesso" /> Pelo menos 8 caracteres</li>
                        <li data-requisito="composicao"><x-administrador.icone nome="sucesso" /> Ao menos uma letra maiúscula e um número</li>
                    </ul>
                </div>

                <button class="botao botao-primario" type="submit">
                    <x-administrador.icone nome="salvar" /> Salvar nova senha
                </button>
            </form>
        </section>
    </div>
@endsection
