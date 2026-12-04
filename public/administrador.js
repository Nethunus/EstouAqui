document.querySelectorAll('.mostrar-senha').forEach((botao) => {
    const entrada = document.getElementById(botao.getAttribute('aria-controls'));
    botao.hidden = false;

    botao.addEventListener('click', () => {
        const mostrar = entrada.type === 'password';
        entrada.type = mostrar ? 'text' : 'password';
        botao.setAttribute('aria-pressed', String(mostrar));
    });
});

const requisitos = document.querySelector('[data-requisitos-senha]');

if (requisitos) {
    const senha = document.getElementById('password');
    const tamanho = requisitos.querySelector('[data-requisito="tamanho"]');
    const composicao = requisitos.querySelector('[data-requisito="composicao"]');

    const atualizarRequisitos = () => {
        tamanho.classList.toggle('requisito-valido', Array.from(senha.value).length >= 8);
        composicao.classList.toggle('requisito-valido', /\p{Lu}/u.test(senha.value) && /[0-9]/.test(senha.value));
    };

    senha.addEventListener('input', atualizarRequisitos);
    atualizarRequisitos();
}

const imagemEvento = document.querySelector('[data-imagem-evento]');

if (imagemEvento) {
    const entrada = imagemEvento.querySelector('input[type="file"]');
    const previa = imagemEvento.querySelector('[data-imagem-previa]');
    const quadroVazio = imagemEvento.querySelector('[data-imagem-vazia]');
    const nome = imagemEvento.querySelector('[data-imagem-nome]');
    const remover = imagemEvento.querySelector('[data-imagem-remover]');
    const excluirAtual = imagemEvento.querySelector('[name="remover_imagem"]');
    let urlPrevia;

    const atualizarImagem = () => {
        if (urlPrevia) {
            URL.revokeObjectURL(urlPrevia);
            urlPrevia = undefined;
        }

        const arquivo = entrada.files[0];
        previa.hidden = true;
        quadroVazio.removeAttribute('hidden');
        nome.textContent = arquivo?.name ?? '';
        remover.hidden = !arquivo;
        if (excluirAtual) {
            excluirAtual.disabled = Boolean(arquivo);
        }

        let fonte = '';
        if (arquivo && entrada.accept.split(',').includes(arquivo.type)) {
            urlPrevia = URL.createObjectURL(arquivo);
            fonte = urlPrevia;
        } else if (!arquivo && !excluirAtual?.checked) {
            fonte = previa.dataset.imagemOriginal ?? '';
        }

        if (fonte) {
            if (previa.getAttribute('src') !== fonte) {
                previa.src = fonte;
            } else if (previa.complete && previa.naturalWidth > 0) {
                mostrarPrevia();
            }
        } else {
            previa.removeAttribute('src');
        }
    };

    const mostrarPrevia = () => {
        previa.hidden = false;
        quadroVazio.setAttribute('hidden', '');
    };

    previa.addEventListener('load', mostrarPrevia);
    entrada.addEventListener('change', atualizarImagem);
    excluirAtual?.addEventListener('change', atualizarImagem);
    remover.addEventListener('click', () => {
        entrada.value = '';
        atualizarImagem();
        entrada.focus();
    });
    atualizarImagem();
}

const certificadoEvento = document.querySelector('[data-certificado-evento]');

if (certificadoEvento) {
    const habilitar = certificadoEvento.querySelector('input[type="checkbox"]');
    const campos = certificadoEvento.querySelector('#dados-certificado');
    const entradas = campos.querySelectorAll('input');
    const atualizarCertificado = () => {
        campos.hidden = !habilitar.checked;
        entradas.forEach((entrada) => {
            entrada.disabled = !habilitar.checked;
            entrada.required = habilitar.checked;
        });
    };

    habilitar.addEventListener('change', atualizarCertificado);
    atualizarCertificado();
}
