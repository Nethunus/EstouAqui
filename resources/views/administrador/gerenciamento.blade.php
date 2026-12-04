@extends('administrador.estrutura')

@section('titulo', 'Administradores do sistema')

@section('conteudo')
    <div class="gestao-titulo">
        <div>
            <h1>Administradores do sistema</h1>
            <p class="descricao">Gerencie contas com acesso completo à área administrativa e status de ativação.</p>
        </div>
        <a class="botao botao-primario" href="{{ route('administrador.gerenciamento.index', ['novo' => 1]) }}#formulario-administrador">
            <x-administrador.icone nome="adicionar-usuario" /> Novo administrador
        </a>
    </div>

    <section class="gestao-indicadores" aria-label="Resumo das contas">
        <article>
            <span>Total de contas</span>
            <strong>{{ $totais->total }}</strong>
            <small>Administradores cadastrados</small>
        </article>
        <article>
            <span>Contas ativas</span>
            <strong class="gestao-total-ativos">{{ $totais->ativos }}</strong>
            <small>Com acesso liberado ao painel</small>
        </article>
        <article>
            <span>Inativos ou pendentes</span>
            <strong>{{ $totais->total - $totais->ativos }}</strong>
            <small>Acesso bloqueado ou aguardando primeiro acesso</small>
        </article>
    </section>

    @if (session('sucesso'))
        <div class="aviso aviso-sucesso" role="status">
            <x-administrador.icone nome="sucesso" />
            {{ session('sucesso') }}
        </div>
    @endif
    @if ($errors->any() && !$exibirFormulario)
        <div class="aviso aviso-erro" role="alert">
            <x-administrador.icone nome="erro" />
            {{ $errors->first() }}
        </div>
    @endif

    <section class="gestao-lista" aria-label="Contas de administradores">
        <form class="gestao-filtros" method="get" action="{{ route('administrador.gerenciamento.index') }}">
            <div class="entrada gestao-busca">
                <x-administrador.icone nome="buscar" class="entrada-icone" />
                <input id="busca" name="busca" type="search" value="{{ $busca }}" maxlength="254"
                    aria-label="Buscar por nome ou e-mail" placeholder="Buscar por nome ou e-mail...">
            </div>
            <div class="gestao-filtro-status">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos</option>
                    <option value="ativos" @selected($status === 'ativos')>Ativos</option>
                    <option value="inativos" @selected($status === 'inativos')>Inativos</option>
                    <option value="pendentes" @selected($status === 'pendentes')>Pendentes</option>
                </select>
                <button class="botao botao-secundario" type="submit">Filtrar</button>
            </div>
        </form>
        <div class="gestao-rolagem" role="region" aria-label="Tabela de administradores" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Administrador</th>
                        <th scope="col">Status</th>
                        <th scope="col">Último acesso</th>
                        <th scope="col" class="gestao-coluna-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($administradores as $conta)
                        @php($statusConta = !$conta->ativo ? 'Inativo' : ($conta->getAuthPassword() === null ? 'Pendente' : 'Ativo'))
                        <tr>
                            <th scope="row">
                                <strong>{{ $conta->nome }}</strong>
                                <small>{{ $conta->email }}</small>
                            </th>
                            <td><span class="gestao-status @if ($statusConta === 'Ativo') gestao-status-ativo @endif">{{ $statusConta }}</span></td>
                            <td class="gestao-ultimo-acesso">
                                @if ($conta->ultimo_acesso_em)
                                    <time datetime="{{ $conta->ultimo_acesso_em->toIso8601String() }}">{{ $conta->ultimo_acesso_em->copy()->timezone('America/Sao_Paulo')->format('d/m/Y, H\hi') }}</time>
                                @else
                                    {{ $statusConta === 'Pendente' ? 'Primeiro acesso pendente' : 'Nenhum acesso registrado' }}
                                @endif
                            </td>
                            <td class="gestao-coluna-acoes">
                                <div class="gestao-acoes">
                                    <a class="botao botao-secundario" href="{{ route('administrador.gerenciamento.editar', $conta) }}#formulario-administrador" aria-label="Editar {{ $conta->nome }}">Editar</a>
                                    <form method="post" action="{{ route('administrador.gerenciamento.redefinicao', $conta) }}">
                                        @csrf
                                        <button class="botao botao-secundario gestao-redefinicao" type="submit" aria-label="Enviar redefinição para {{ $conta->nome }}" @disabled(!$conta->ativo)>Enviar redefinição</button>
                                    </form>
                                    <form method="post" action="{{ route('administrador.gerenciamento.status', $conta) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="ativo" value="{{ $conta->ativo ? '0' : '1' }}">
                                        <button class="botao botao-secundario" type="submit" aria-label="{{ $conta->ativo ? 'Desativar' : 'Ativar' }} {{ $conta->nome }}"
                                            @disabled($conta->is(auth()->user()))>{{ $conta->ativo ? 'Desativar' : 'Ativar' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="gestao-vazio">Nenhum administrador encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($exibirFormulario)
        <section class="gestao-formulario" id="formulario-administrador" aria-labelledby="formulario-titulo">
            <div class="gestao-formulario-titulo">
                <h2 id="formulario-titulo">{{ $administrador ? 'Editar administrador' : 'Novo administrador' }}</h2>
                <a class="botao botao-secundario" href="{{ route('administrador.gerenciamento.index') }}" aria-label="Fechar formulário">
                    <x-administrador.icone nome="fechar" />
                </a>
            </div>
            @if ($errors->any())
                <div class="aviso aviso-erro" id="formulario-erros" role="alert">
                    <x-administrador.icone nome="erro" />
                    <div>
                        @foreach ($errors->all() as $erro)
                            <p>{{ $erro }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
            <form method="post" action="{{ $administrador ? route('administrador.gerenciamento.atualizar', $administrador) : route('administrador.gerenciamento.armazenar') }}">
                @csrf
                @if ($administrador)
                    @method('PATCH')
                @endif
                <div class="campo">
                    <label for="nome">Nome completo</label>
                    <input id="nome" name="nome" type="text" value="{{ old('nome', $administrador?->nome) }}" placeholder="Ex.: Rafael Tavares" maxlength="255" required
                        @if ($errors->has('nome')) aria-invalid="true" aria-describedby="formulario-erros" @endif>
                </div>
                <div class="campo">
                    <label for="email">E-mail institucional</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $administrador?->email) }}" placeholder="nome@multirio.rio.br" maxlength="254" required
                        @if ($errors->has('email')) aria-invalid="true" aria-describedby="formulario-erros" @endif>
                </div>
                <div class="gestao-formulario-acoes">
                    <a class="botao botao-secundario" href="{{ route('administrador.gerenciamento.index') }}">Cancelar</a>
                    <button class="botao botao-primario" type="submit"><x-administrador.icone nome="salvar" /> Salvar administrador</button>
                </div>
            </form>
        </section>
    @endif
@endsection
