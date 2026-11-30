const formulario = document.querySelector(
    '[data-formulario-transacao]'
);
const mensagem = document.querySelector(
    '[data-mensagem]'
);
formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();
    const botao = formulario.querySelector(
        'button[type="submit"]'
    );
    botao.disabled = true;
    mensagem.textContent = 'Salvando...';
    try {
        const resposta = await fetch(formulario.action, {
            method: 'POST',
            body: new FormData(formulario)
        });
        const dados = await resposta.json();
        if (!resposta.ok) {
            throw new Error(
                dados.erro || 'Não foi possível salvar.'
            );
        }
        mensagem.dataset.estado = 'sucesso';
        mensagem.textContent = dados.mensagem;
        setTimeout(() => {
            window.location.assign(
                'dashboard.php?aviso=salvo'
            );
        }, 700);
    }
    catch (erro) {
        mensagem.dataset.estado = 'erro';
        mensagem.textContent = erro.message;
        botao.disabled = false;
    }
});
