@php
    $invalido = $errors->has($id)
        || ($id === 'password_confirmation' && $errors->has('password'))
        || ($id === 'password' && $errors->has('credenciais'));
    $descricao = trim(($descricaoSenha ?? '').($invalido ? ' formulario-erros' : ''));
@endphp
<div class="entrada entrada-senha">
    <x-administrador.icone nome="cadeado" class="entrada-icone" />
    <input id="{{ $id }}" name="{{ $id }}" type="password" autocomplete="{{ $autocomplete }}"
        placeholder="{{ $placeholder }}" required
        @if ($invalido) aria-invalid="true" @endif @if ($descricao !== '') aria-describedby="{{ $descricao }}" @endif>
    <button class="mostrar-senha" type="button" aria-label="{{ $rotuloVisibilidade ?? 'Mostrar senha' }}" aria-pressed="false" aria-controls="{{ $id }}" hidden>
        <x-administrador.icone nome="mostrar" class="icone-mostrar" />
        <x-administrador.icone nome="ocultar" class="icone-ocultar" />
    </button>
</div>
