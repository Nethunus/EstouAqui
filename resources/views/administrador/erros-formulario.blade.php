@if ($errors->any())
    <div class="aviso aviso-erro" role="alert" id="formulario-erros">
        <x-administrador.icone nome="erro" />
        <div>
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    </div>
@endif
