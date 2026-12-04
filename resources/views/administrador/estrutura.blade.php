<!doctype html>
<html lang="pt-BR">
<head>
    @include('administrador.metadados')
    <link rel="stylesheet" href="{{ asset('painel-administrativo.css') }}">
    @stack('scripts')
</head>
<body class="painel-administrativo">
    <header class="painel-cabecalho">
        <div class="painel-largura painel-barra">
            <a class="painel-marca" href="{{ route('administrador.painel') }}" aria-label="Início da área administrativa">
                <img src="{{ asset('logo_estou_aqui.png') }}" alt="Estou Aqui" width="71" height="32">
            </a>
            <nav class="painel-menu" aria-label="Navegação administrativa">
                <a href="{{ route('administrador.eventos.index') }}" @if (request()->routeIs('administrador.eventos.*')) aria-current="page" @endif>Eventos</a>
                <span aria-disabled="true">Atividades</span>
                <span aria-disabled="true">Relatórios</span>
                <a href="{{ route('administrador.gerenciamento.index') }}" @if (request()->routeIs('administrador.gerenciamento.*')) aria-current="page" @endif>Administradores</a>
            </nav>
            <div class="painel-conta">
                <span class="painel-usuario" title="{{ auth()->user()->nome }}">
                    <x-administrador.icone nome="usuario" />
                    <span>{{ auth()->user()->nome }}</span>
                </span>
                <a class="botao botao-secundario painel-atalho" href="{{ route('administrador.senha.trocar') }}" aria-label="Trocar senha" title="Trocar senha"
                    @if (request()->routeIs('administrador.senha.trocar')) aria-current="page" @endif>
                    <x-administrador.icone nome="chave" /> <span>Trocar senha</span>
                </a>
                <form method="post" action="{{ route('administrador.sair') }}">
                    @csrf
                    <button class="botao botao-secundario painel-sair" type="submit" aria-label="Sair" title="Sair">
                        <x-administrador.icone nome="sair" /> <span>Sair</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="painel-largura painel-conteudo">
        @yield('conteudo')
    </main>

    @include('administrador.rodape')
</body>
</html>
