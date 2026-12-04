@extends('administrador.estrutura')

@section('titulo', 'Excluir evento')

@section('conteudo')
    <div class="evento-criacao">
        <div class="evento-cabecalho">
            <a class="voltar" href="{{ route('administrador.eventos.index') }}">
                <x-administrador.icone nome="voltar" /> Voltar aos eventos
            </a>
            <h1>Excluir evento</h1>
        </div>

        <section class="evento-cartao eventos-confirmacao" aria-labelledby="evento-a-excluir">
            <h2 id="evento-a-excluir">{{ $evento->nome }}</h2>
            @if ($possuiVinculos)
                <p role="status">A exclusão está bloqueada enquanto o evento tiver atividades vinculadas ou certificado configurado.</p>
            @else
                <p>Confirme a exclusão permanente deste evento.</p>
                <form class="evento-acoes" method="post" action="{{ route('administrador.eventos.destruir', $evento->id) }}">
                    @csrf
                    @method('DELETE')
                    <a class="botao botao-secundario" href="{{ route('administrador.eventos.index') }}">Cancelar</a>
                    <button class="botao botao-primario botao-excluir-confirmar" type="submit">Excluir evento</button>
                </form>
            @endif
        </section>
    </div>
@endsection
