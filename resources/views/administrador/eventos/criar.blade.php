@extends('administrador.estrutura')

@section('titulo', isset($evento) ? 'Editar evento' : 'Criar Evento')

@push('scripts')
    <script src="{{ asset('administrador.js') }}" defer></script>
@endpush

@section('conteudo')
    @php
        $valores = array_filter(session()->getOldInput(), 'is_string');
        $editando = isset($evento);
        $imagemAtual = $editando && $evento->imagem_caminho ? route('administrador.eventos.imagem', $evento->id) : null;
        $certificadoHabilitado = ($valores['certificado'] ?? (isset($certificado) ? '1' : '0')) === '1';
    @endphp

    <div class="evento-criacao">
        <div class="evento-cabecalho">
            <a class="voltar" href="{{ route('administrador.eventos.index') }}">
                <x-administrador.icone nome="voltar" /> Voltar aos eventos
            </a>
            <h1>{{ $editando ? 'Editar evento' : 'Criar Evento' }}</h1>
        </div>

        <form class="evento-formulario" method="post" enctype="multipart/form-data"
            action="{{ $editando ? route('administrador.eventos.atualizar', $evento->id) : route('administrador.eventos.armazenar') }}">
            @csrf
            @if ($editando)
                @method('PATCH')
            @endif

            <section class="evento-cartao" aria-labelledby="dados-evento">
                <h2 id="dados-evento">Dados do evento</h2>

                <div class="evento-campos">
                    <div class="campo">
                        <label for="nome">Título do evento</label>
                        <div class="entrada">
                            <input id="nome" name="nome" type="text" value="{{ $valores['nome'] ?? ($evento->nome ?? '') }}" maxlength="255" required
                                @error('nome') aria-invalid="true" aria-describedby="erro-nome" @enderror>
                        </div>
                        @error('nome')
                            <p class="evento-erro" id="erro-nome" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="evento-ajuda">As datas e os horários são definidos nas sessões das atividades do evento.</p>

                    <div class="campo" data-imagem-evento>
                        <span id="titulo-imagem-evento">Imagem ou logotipo do evento (opcional)</span>
                        <div class="evento-imagem">
                            <div class="evento-imagem-quadro">
                                <x-administrador.icone nome="imagem" data-imagem-vazia :hidden="$imagemAtual !== null" />
                                <img data-imagem-previa alt="Prévia da imagem do evento"
                                    @if ($imagemAtual) src="{{ $imagemAtual }}" data-imagem-original="{{ $imagemAtual }}" @else hidden @endif>
                            </div>
                            <div class="evento-imagem-detalhes">
                                <p class="evento-ajuda" id="ajuda-imagem-evento">Exibida no card do evento na página pública de presença. JPEG, PNG, WebP ou GIF, até 2 MB.</p>
                                <div class="evento-imagem-acoes">
                                    <label class="botao botao-secundario evento-imagem-selecionar">
                                        <x-administrador.icone nome="carregar" />
                                        <span id="selecionar-imagem-evento">{{ $imagemAtual ? 'Substituir imagem' : 'Selecionar imagem' }}</span>
                                        <input id="imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp,image/gif"
                                            aria-labelledby="titulo-imagem-evento selecionar-imagem-evento"
                                            aria-describedby="ajuda-imagem-evento @error('imagem') erro-imagem-evento @enderror"
                                            @error('imagem') aria-invalid="true" @enderror>
                                    </label>
                                    <button class="botao botao-secundario" type="button" data-imagem-remover hidden>Limpar seleção</button>
                                </div>
                                @if ($imagemAtual)
                                    <label class="lembrar evento-imagem-excluir">
                                        <input type="checkbox" name="remover_imagem" value="1" @checked(($valores['remover_imagem'] ?? '') === '1')>
                                        Remover imagem atual
                                    </label>
                                @endif
                                <p class="evento-ajuda evento-imagem-nome" data-imagem-nome role="status"></p>
                            </div>
                        </div>
                        @error('imagem')
                            <p class="evento-erro" id="erro-imagem-evento" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            @unless ($editando)
            <section class="evento-cartao" aria-labelledby="atividades-evento">
                <h2 id="atividades-evento">Atividades vinculadas</h2>
                <p class="evento-vazio">As atividades podem ser vinculadas depois que o evento for salvo.</p>
            </section>
            @endunless

            <section class="evento-cartao" aria-labelledby="certificado-evento" data-certificado-evento>
                <div class="evento-certificado">
                    <div>
                        <h2 id="certificado-evento">Certificado do evento</h2>
                        <p class="evento-ajuda" id="ajuda-certificado">Você pode vincular as atividades depois. As de presença identificada ou certificada entram automaticamente no cálculo.</p>
                    </div>
                    <label class="evento-opcao-certificado">
                        <input type="hidden" name="certificado" value="0">
                        <input type="checkbox" name="certificado" value="1" aria-describedby="ajuda-certificado @error('certificado') erro-certificado @enderror"
                            aria-controls="dados-certificado" @checked($certificadoHabilitado) @error('certificado') aria-invalid="true" @enderror>
                        Habilitar certificado
                    </label>
                </div>
                @error('certificado')
                    <p class="evento-erro" id="erro-certificado" role="alert">{{ $message }}</p>
                @enderror
                <div class="evento-certificado-campos" id="dados-certificado">
                    <div class="campo">
                        <label for="percentual-minimo">Percentual mínimo obrigatório (%)</label>
                        <div class="entrada">
                            <input id="percentual-minimo" type="number" name="percentual_minimo" min="0.01" max="100" step="0.01"
                                value="{{ $valores['percentual_minimo'] ?? ($certificado->percentual_minimo ?? '') }}"
                                @error('percentual_minimo') aria-invalid="true" aria-describedby="erro-percentual-minimo" @enderror>
                        </div>
                        @error('percentual_minimo')
                            <p class="evento-erro" id="erro-percentual-minimo" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="campo">
                        <label for="modelo-codigo">Código do modelo (Certificados MultiRio)</label>
                        <div class="entrada">
                            <input id="modelo-codigo" name="modelo_codigo" type="text" maxlength="100"
                                value="{{ $valores['modelo_codigo'] ?? ($certificado->modelo_codigo ?? '') }}"
                                @error('modelo_codigo') aria-invalid="true" aria-describedby="erro-modelo-codigo" @enderror>
                        </div>
                        @error('modelo_codigo')
                            <p class="evento-erro" id="erro-modelo-codigo" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="evento-acoes">
                <a class="botao botao-secundario" href="{{ route('administrador.eventos.index') }}">Cancelar</a>
                <button class="botao botao-primario" type="submit">{{ $editando ? 'Salvar alterações' : 'Salvar evento' }}</button>
            </div>
        </form>
    </div>
@endsection
