@extends('administrador.estrutura')

@section('titulo', 'Eventos')

@section('conteudo')
    <div class="eventos-gestao">
        <div class="gestao-titulo">
            <h1>Eventos</h1>
            <a class="botao botao-primario" href="{{ route('administrador.eventos.criar') }}">
                <x-administrador.icone nome="adicionar" /> Criar evento
            </a>
        </div>

        @if (session()->hasAny(['evento_criado', 'evento_atualizado', 'evento_excluido']))
            <div class="aviso aviso-sucesso" role="status">
                <x-administrador.icone nome="sucesso" />
                @if (session()->has('evento_criado'))
                    <span>Evento “{{ session('evento_criado') }}” criado com sucesso.</span>
                @elseif (session()->has('evento_atualizado'))
                    <span>Evento “{{ session('evento_atualizado') }}” atualizado com sucesso.</span>
                @else
                    <span>Evento “{{ session('evento_excluido') }}” excluído com sucesso.</span>
                @endif
            </div>
        @endif

        <form class="eventos-filtros evento-cartao" method="get" action="{{ route('administrador.eventos.index') }}" aria-label="Filtrar eventos">
            <div class="campo eventos-busca">
                <label for="busca-evento">Título do evento</label>
                <div class="entrada">
                    <x-administrador.icone nome="buscar" class="entrada-icone" />
                    <input id="busca-evento" name="busca" type="search" value="{{ $busca }}" maxlength="255" placeholder="Buscar por título">
                </div>
            </div>
            <div class="campo eventos-filtro-certificado">
                <label for="filtro-certificado-evento">Certificado do evento</label>
                <select id="filtro-certificado-evento" name="certificado">
                    <option value="">Todos</option>
                    <option value="com" @selected($certificado === 'com')>Com certificado</option>
                    <option value="sem" @selected($certificado === 'sem')>Sem certificado</option>
                </select>
            </div>
            <div class="eventos-filtro-acoes">
                <button type="submit" class="botao botao-secundario">Filtrar</button>
                @if ($busca !== '' || $certificado !== '')
                    <a class="botao botao-secundario" href="{{ route('administrador.eventos.index') }}">Limpar filtros</a>
                @endif
            </div>
        </form>

        <section class="eventos-lista" aria-label="Lista de eventos cadastrados">
            @forelse ($eventos as $evento)
                <article class="evento-cartao">
                    <div class="eventos-dados">
                        @if ($evento->imagem_caminho)
                            <img class="eventos-miniatura" src="{{ route('administrador.eventos.imagem', $evento->id) }}" alt="" width="64" height="64" loading="lazy">
                        @endif
                        <div class="eventos-resumo">
                            <div class="eventos-identificacao">
                                <h2>{{ $evento->nome }}</h2>
                                @if ($evento->modelo_codigo !== null)
                                    <span class="gestao-status gestao-status-ativo">Certificado configurado ({{ rtrim(rtrim(number_format((float) $evento->percentual_minimo, 2, ',', ''), '0'), ',') }}%)</span>
                                @else
                                    <span class="gestao-status">Sem certificado de evento</span>
                                @endif
                            </div>
                            <p>{{ $evento->total_atividades }} {{ (int) $evento->total_atividades === 1 ? 'atividade vinculada' : 'atividades vinculadas' }}</p>
                            @if ($evento->modelo_codigo !== null)
                                <p class="evento-ajuda">Modelo <code>{{ $evento->modelo_codigo }}</code></p>
                            @endif
                        </div>
                    </div>
                    <div class="eventos-acoes">
                        <a class="botao botao-primario" href="{{ route('administrador.eventos.editar', $evento->id) }}" aria-label="Editar {{ $evento->nome }}">
                            <x-administrador.icone nome="editar" /> Editar
                        </a>
                        <a class="botao botao-secundario botao-excluir" href="{{ route('administrador.eventos.excluir', $evento->id) }}" aria-label="Excluir {{ $evento->nome }}">
                            <x-administrador.icone nome="excluir" /> Excluir
                        </a>
                    </div>
                </article>
            @empty
                <p class="evento-vazio">{{ $busca !== '' || $certificado !== '' ? 'Nenhum evento encontrado com esses filtros.' : 'Nenhum evento cadastrado.' }}</p>
            @endforelse
        </section>

        @if ($eventos->hasPages())
            <nav class="eventos-paginacao" aria-label="Paginação de eventos">
                @if ($eventos->previousPageUrl())
                    <a class="botao botao-secundario" href="{{ $eventos->previousPageUrl() }}" rel="prev">Anterior</a>
                @endif
                <span>Página {{ $eventos->currentPage() }} de {{ $eventos->lastPage() }}</span>
                @if ($eventos->nextPageUrl())
                    <a class="botao botao-secundario" href="{{ $eventos->nextPageUrl() }}" rel="next">Próxima</a>
                @endif
            </nav>
        @endif
    </div>
@endsection
