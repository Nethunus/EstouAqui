<div class="campo">
    <label for="email">E-mail institucional</label>
    <div class="entrada">
        <x-administrador.icone nome="email" class="entrada-icone" />
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="{{ $autocomplete }}"
            placeholder="nome@multirio.rio.br" maxlength="254" required
            @if ($errors->has('email') || $errors->has('credenciais')) aria-invalid="true" aria-describedby="formulario-erros" @endif>
    </div>
</div>
