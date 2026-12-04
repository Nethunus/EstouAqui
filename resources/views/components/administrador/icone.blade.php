@props(['nome'])
<svg {{ $attributes->class('icone') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($nome)
        @case('voltar')
            <path d="m12 5-7 7 7 7M5 12h14"/>
            @break
        @case('email')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            @break
        @case('cadeado')
            <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
            @break
        @case('mostrar')
            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>
            @break
        @case('ocultar')
            <path d="m3 3 18 18M10 6.2A12 12 0 0 1 12 6c6.5 0 10 6 10 6a16 16 0 0 1-2.8 3.3M6.1 7.7A16 16 0 0 0 2 12s3.5 6 10 6a11 11 0 0 0 4.4-.9"/>
            @break
        @case('entrar')
            <path d="M13 4h6v16h-6m-2-12 4 4-4 4m4-4H3"/>
            @break
        @case('sair')
            <path d="M11 4H5v16h6m5-12 4 4-4 4m4-4H9"/>
            @break
        @case('enviar')
            <path d="m22 2-7 20-4-9-9-4 20-7ZM11 13 22 2"/>
            @break
        @case('repetir')
            <path d="M20 10a8 8 0 1 0 .4 4M20 5v5h-5"/>
            @break
        @case('usuario')
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="9" r="3"/><path d="M5.5 18a7 7 0 0 1 13 0"/>
            @break
        @case('chave')
            <path d="M15.5 3a5.5 5.5 0 0 0-5.1 7.5L3 18v3h3l2-2v-2h2l3.4-3.4A5.5 5.5 0 1 0 15.5 3Z"/><circle cx="17" cy="7" r="1"/>
            @break
        @case('adicionar-usuario')
            <circle cx="9" cy="7" r="3"/><path d="M3 20v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2m3-13v6m-3-3h6"/>
            @break
        @case('buscar')
            <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 5 5"/>
            @break
        @case('fechar')
            <path d="m6 6 12 12M6 18 18 6"/>
            @break
        @case('salvar')
            <path d="M5 3h12l4 4v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm2 0v6h10V3M7 21v-7h10v7"/>
            @break
        @case('imagem')
            <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>
            @break
        @case('carregar')
            <path d="M12 16V3m-5 5 5-5 5 5M4 16v4h16v-4"/>
            @break
        @case('adicionar')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('editar')
            <path d="M4 16 16.5 3.5a2.8 2.8 0 0 1 4 4L8 20H4v-4Zm10-10 4 4"/>
            @break
        @case('excluir')
            <path d="M3 6h18M9 6V3h6v3m4 0-1 15H6L5 6m5 4v7m4-7v7"/>
            @break
        @case('sucesso')
            <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
            @break
        @case('erro')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 3h.01"/>
            @break
    @endswitch
</svg>
