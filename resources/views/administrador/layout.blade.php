<!doctype html>
<html lang="pt-BR">
<head>
    @include('administrador.metadados')
    <script src="{{ asset('administrador.js') }}" defer></script>
</head>
<body>
    <header class="pagina-topo">
        @yield('topo')
    </header>

    <main>
        <section class="cartao" aria-labelledby="titulo">
            <div class="cartao-cabecalho">
                <img class="marca" src="{{ asset('logo_estou_aqui.png') }}" alt="Estou Aqui MultiRio" width="89" height="40">
                <div>
                    <h1 id="titulo">@yield('titulo')</h1>
                    @hasSection('descricao')
                        <p class="descricao">@yield('descricao')</p>
                    @endif
                </div>
            </div>

            @include('administrador.erros-formulario')

            @yield('conteudo')
        </section>
    </main>

    @include('administrador.rodape')
</body>
</html>
