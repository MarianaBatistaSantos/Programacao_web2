const formulario = document.querySelector('[data-formulario-transacao]');
const campoTipo = document.querySelector('#tipo-transacao');
const campoCategoria = document.querySelector('#categoria');
const mensagem = document.querySelector('[data-mensagem]');

const todasCategorias = JSON.parse(formulario.dataset.categorias || '[]');
const categoriaInicial = formulario.dataset.categoriaInicial || '';

[campoTipo, campoCategoria].forEach(inicializarSelectCustomizado);

function atualizarCategorias(valorSelecionado = '') {
  const placeholder = criarElemento('option', '', 'Selecione');
  placeholder.value = '';

  const opcoes = todasCategorias
    .filter((cat) => cat.tipo === campoTipo.value)
    .map((cat) => {
      const opcao = criarElemento('option', '', cat.nome);
      opcao.value = String(cat.id);
      return opcao;
    });

  campoCategoria.replaceChildren(placeholder, ...opcoes);
  campoCategoria.value = valorSelecionado !== '0' ? valorSelecionado : '';
  sincronizarSelect(campoCategoria);
}

campoTipo.addEventListener('change', () => {
  atualizarCategorias('');
});

atualizarCategorias(categoriaInicial);

formulario.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  if (!campoCategoria.value) {
    mensagem.dataset.estado = 'erro';
    mensagem.textContent = 'Selecione uma categoria.';
    selectsCustomizados.get(campoCategoria)?.botao.focus();
    return;
  }

  const botao = formulario.querySelector('button[type="submit"]');
  botao.disabled = true;
  mensagem.dataset.estado = 'carregando';
  mensagem.textContent = 'Salvando...';

  try {
    const resposta = await fetch(formulario.action, {
      method: 'POST',
      body: new FormData(formulario),
    });
    const dados = await resposta.json();

    if (!resposta.ok) {
      throw new Error(dados.erro || 'Não foi possível salvar.');
    }

    mensagem.dataset.estado = 'sucesso';
    mensagem.textContent = dados.mensagem;
    setTimeout(() => {
      window.location.assign('dashboard.php?aviso=salvo');
    }, 500);
  } catch (erro) {
    mensagem.dataset.estado = 'erro';
    mensagem.textContent = erro instanceof TypeError
      ? 'Falha de conexão. Tente novamente.'
      : erro.message;
    botao.disabled = false;
  }
});
