const dinheiro = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

const periodo = document.querySelector('#periodo');
const busca = document.querySelector('#busca');
const tipo = document.querySelector('#tipo');
const feedback = document.querySelector('[data-feedback]');
const tabelaContainer = document.querySelector('[data-tabela]');
const corpoTabela = document.querySelector('[data-transacoes]');
const estadoVazio = document.querySelector('[data-vazio]');
const vazioTitulo = document.querySelector('[data-vazio-titulo]');
const vazioTexto = document.querySelector('[data-vazio-texto]');
const botaoVazio = document.querySelector('[data-botao-vazio]');

const modalTransacao = document.querySelector('#modal-transacao');
const modalTitulo = document.querySelector('#modal-titulo');
const formTransacao = document.querySelector('#form-transacao');
const campoId = document.querySelector('#transacao-id');
const campoDescricao = document.querySelector('#transacao-descricao');
const campoValor = document.querySelector('#transacao-valor');
const campoData = document.querySelector('#transacao-data');
const campoTipo = document.querySelector('#transacao-tipo');
const campoCategoria = document.querySelector('#transacao-categoria');
const erroModal = document.querySelector('[data-erro-modal]');
const botaoSalvar = document.querySelector('[data-salvar-transacao]');

const modalExcluir = document.querySelector('#modal-excluir');
const nomeExcluir = document.querySelector('[data-excluir-nome]');
const erroExcluir = document.querySelector('[data-erro-excluir]');
const botaoConfirmarExcluir = document.querySelector('[data-confirmar-excluir]');

let transacoesPeriodo = [];
let todasCategorias = [];
let idParaExcluir = null;

[periodo, tipo, campoTipo, campoCategoria].forEach(inicializarSelectCustomizado);

function normalizar(texto) {
  return texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}

function formatarData(iso) {
  const [ano, mes, dia] = iso.split('-');
  return `${dia}/${mes}/${ano}`;
}

function mostrarFeedback(texto, estado = 'sucesso') {
  feedback.dataset.estado = estado;
  feedback.textContent = texto;
  feedback.hidden = false;
}

function atualizarOpcoesCategoria(valorSelecionado = '') {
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
  campoCategoria.value = valorSelecionado;
  sincronizarSelect(campoCategoria);
}

campoTipo.addEventListener('change', () => {
  atualizarOpcoesCategoria('');
});

async function carregarCategorias() {
  const resposta = await fetch('api/categorias/listar.php', { cache: 'no-store' });
  if (resposta.redirected) {
    window.location.assign(resposta.url);
    return;
  }
  const dados = await resposta.json();
  if (!resposta.ok) return;

  todasCategorias = dados.categorias;
  atualizarOpcoesCategoria(campoCategoria.value);
}

function renderizarResumo(resumo) {
  document.querySelector('[data-saldo]').textContent = dinheiro.format(resumo.saldo);
  document.querySelector('[data-receitas]').textContent = dinheiro.format(resumo.receitas);
  document.querySelector('[data-despesas]').textContent = dinheiro.format(resumo.despesas);
  document.querySelector('[data-quantidade-receitas]').textContent =
    resumo.qtd_receitas + (resumo.qtd_receitas === 1 ? ' entrada no período' : ' entradas no período');
  document.querySelector('[data-quantidade-despesas]').textContent =
    resumo.qtd_despesas + (resumo.qtd_despesas === 1 ? ' saída no período' : ' saídas no período');

  const itensCategorias = resumo.despesas_por_categoria.map((item) => {
    const grupo = criarElemento('div');
    const cabecalho = criarElemento('div', 'categoria-cabecalho');
    cabecalho.append(
      criarElemento('span', '', item.categoria),
      criarElemento('span', '', dinheiro.format(item.total))
    );
    const barra = criarElemento('progress', 'categoria-barra');
    barra.max = resumo.despesas || 1;
    barra.value = item.total;
    barra.setAttribute('aria-label', `${item.categoria}: ${dinheiro.format(item.total)}`);
    grupo.append(cabecalho, barra);
    return grupo;
  });

  document.querySelector('[data-categorias]').replaceChildren(
    ...(itensCategorias.length
      ? itensCategorias
      : [criarElemento('p', 'dash-vazio', 'Nenhuma despesa neste período.')])
  );
}

function renderizarTabela() {
  const termo = normalizar(busca.value.trim());
  const filtradas = transacoesPeriodo.filter((item) => {
    const bateTipo = tipo.value === 'todos' || item.tipo === tipo.value;
    const bateBusca = normalizar(`${item.descricao} ${item.categoria}`).includes(termo);
    return bateTipo && bateBusca;
  });

  const linhas = filtradas.map((item) => {
    const linha = criarElemento('tr');

    const colDescricao = criarElemento('td');
    colDescricao.append(
      criarElemento('span', 'transacao-descricao', item.descricao),
      criarElemento('span', 'transacao-categoria', item.categoria)
    );

    const colData = criarElemento('td', '', formatarData(item.data));

    const colValor = criarElemento('td');
    const sinal = item.tipo === 'receita' ? '+ ' : '− ';
    const classeValor = item.tipo === 'receita' ? 'valor-transacao receita' : 'valor-transacao';
    colValor.append(criarElemento('span', classeValor, sinal + dinheiro.format(item.valor)));

    const colAcoes = criarElemento('td');
    const grupoAcoes = criarElemento('div', 'acoes-celula');

    const btnEditar = criarElemento('button', 'acao-botao');
    btnEditar.type = 'button';
    btnEditar.title = 'Editar transação';
    btnEditar.setAttribute('aria-label', `Editar ${item.descricao}`);
    btnEditar.append(criarElemento('i', 'bi bi-pencil'));
    btnEditar.addEventListener('click', () => abrirModalEdicao(item));

    const btnExcluir = criarElemento('button', 'acao-botao excluir');
    btnExcluir.type = 'button';
    btnExcluir.title = 'Excluir transação';
    btnExcluir.setAttribute('aria-label', `Excluir ${item.descricao}`);
    btnExcluir.append(criarElemento('i', 'bi bi-trash3'));
    btnExcluir.addEventListener('click', () => abrirModalExclusao(item));

    grupoAcoes.append(btnEditar, btnExcluir);
    colAcoes.append(grupoAcoes);

    linha.append(colDescricao, colData, colValor, colAcoes);
    return linha;
  });

  corpoTabela.replaceChildren(...linhas);
  document.querySelector('[data-contagem]').textContent =
    filtradas.length + (filtradas.length === 1 ? ' registro' : ' registros');
  document.querySelector('[data-resultado]').textContent =
    `${filtradas.length} movimentações encontradas.`;

  const temLinhas = filtradas.length > 0;
  tabelaContainer.hidden = !temLinhas;
  estadoVazio.hidden = temLinhas;

  if (!temLinhas) {
    const semDadosNoPeriodo = transacoesPeriodo.length === 0;
    vazioTitulo.textContent = semDadosNoPeriodo
      ? 'Você ainda não tem nenhuma transação'
      : 'Nenhuma movimentação encontrada';
    vazioTexto.textContent = semDadosNoPeriodo
      ? 'Adicione sua primeira receita ou despesa para começar a acompanhar seu mês.'
      : 'Experimente limpar a busca ou escolher outro filtro.';
    botaoVazio.hidden = !semDadosNoPeriodo;
  }
}

async function carregarTransacoes() {
  const parametro = periodo.value && periodo.value !== 'todos'
    ? `?periodo=${encodeURIComponent(periodo.value)}`
    : '';
  const resposta = await fetch(`api/transacoes/listar.php${parametro}`, { cache: 'no-store' });
  if (resposta.redirected) {
    window.location.assign(resposta.url);
    return;
  }
  const dados = await resposta.json();
  if (!resposta.ok) {
    mostrarFeedback(dados.erro || 'Não foi possível carregar as movimentações.', 'erro');
    return;
  }

  transacoesPeriodo = dados.transacoes;
  renderizarResumo(dados.resumo);
  renderizarTabela();
}

function dataPadraoModal() {
  const hoje = new Date().toISOString().slice(0, 10);
  if (periodo.value === 'todos' || hoje.startsWith(periodo.value)) {
    return hoje;
  }
  return `${periodo.value}-01`;
}

function abrirModalNova() {
  formTransacao.reset();
  campoId.value = '';
  campoData.value = dataPadraoModal();
  campoTipo.value = 'despesa';
  sincronizarSelect(campoTipo);
  atualizarOpcoesCategoria('');
  erroModal.textContent = '';
  modalTitulo.textContent = 'Nova transação';
  formTransacao.action = 'api/transacoes/inserir_exe.php';
  modalTransacao.showModal();
  campoDescricao.focus();
}

function abrirModalEdicao(item) {
  formTransacao.reset();
  campoId.value = String(item.id);
  campoDescricao.value = item.descricao;
  campoValor.value = item.valor.toFixed(2);
  campoData.value = item.data;
  campoTipo.value = item.tipo;
  sincronizarSelect(campoTipo);
  atualizarOpcoesCategoria(String(item.id_categoria));
  erroModal.textContent = '';
  modalTitulo.textContent = 'Editar transação';
  formTransacao.action = 'api/transacoes/editar_exe.php';
  modalTransacao.showModal();
  campoDescricao.focus();
}

function abrirModalExclusao(item) {
  idParaExcluir = item.id;
  nomeExcluir.textContent = item.descricao;
  erroExcluir.textContent = '';
  modalExcluir.showModal();
}

document.querySelectorAll('[data-nova-transacao]').forEach((botao) => {
  botao.addEventListener('click', abrirModalNova);
});

document.querySelectorAll('[data-fechar-modal]').forEach((botao) => {
  botao.addEventListener('click', () => {
    fecharTodosSelects();
    modalTransacao.close();
  });
});

document.querySelectorAll('[data-fechar-excluir]').forEach((botao) => {
  botao.addEventListener('click', () => modalExcluir.close());
});

[modalTransacao, modalExcluir].forEach((modal) => {
  modal.addEventListener('click', (evento) => {
    if (evento.target !== modal) return;
    const retangulo = modal.getBoundingClientRect();
    const clicouFora =
      evento.clientX < retangulo.left ||
      evento.clientX > retangulo.right ||
      evento.clientY < retangulo.top ||
      evento.clientY > retangulo.bottom;
    if (clicouFora) {
      fecharTodosSelects();
      modal.close();
    }
  });
});

formTransacao.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  if (!campoCategoria.value) {
    erroModal.textContent = 'Selecione uma categoria.';
    selectsCustomizados.get(campoCategoria)?.botao.focus();
    return;
  }

  botaoSalvar.disabled = true;
  erroModal.textContent = '';

  try {
    const resposta = await fetch(formTransacao.action, {
      method: 'POST',
      body: new FormData(formTransacao),
    });
    const dados = await resposta.json();

    if (!resposta.ok) {
      throw new Error(dados.erro || 'Não foi possível salvar a transação.');
    }

    const mesSalvo = campoData.value.slice(0, 7);
    if (periodo.value !== 'todos' && periodo.value !== mesSalvo) {
      const temOpcao = [...periodo.options].some((op) => op.value === mesSalvo);
      periodo.value = temOpcao ? mesSalvo : 'todos';
      sincronizarSelect(periodo);
    }

    fecharTodosSelects();
    modalTransacao.close();
    mostrarFeedback(dados.mensagem);
    await carregarTransacoes();
  } catch (erro) {
    erroModal.textContent = erro instanceof TypeError
      ? 'Falha de conexão. Tente novamente.'
      : erro.message;
  } finally {
    botaoSalvar.disabled = false;
  }
});

botaoConfirmarExcluir.addEventListener('click', async () => {
  if (!idParaExcluir) return;
  botaoConfirmarExcluir.disabled = true;
  erroExcluir.textContent = '';

  try {
    const corpo = new FormData();
    corpo.set('id', String(idParaExcluir));

    const resposta = await fetch('api/transacoes/excluir_exe.php', {
      method: 'POST',
      body: corpo,
    });
    const dados = await resposta.json();

    if (!resposta.ok) {
      throw new Error(dados.erro || 'Não foi possível excluir a transação.');
    }

    modalExcluir.close();
    mostrarFeedback(dados.mensagem);
    await carregarTransacoes();
  } catch (erro) {
    erroExcluir.textContent = erro instanceof TypeError
      ? 'Falha de conexão. Tente novamente.'
      : erro.message;
  } finally {
    botaoConfirmarExcluir.disabled = false;
  }
});

periodo.addEventListener('change', () => {
  feedback.hidden = true;
  carregarTransacoes();
});
busca.addEventListener('input', renderizarTabela);
tipo.addEventListener('change', renderizarTabela);

if (new URLSearchParams(window.location.search).get('aviso') === 'salvo') {
  mostrarFeedback('Transação salva com sucesso.');
  window.history.replaceState(null, '', window.location.pathname);
}

carregarCategorias();
carregarTransacoes();
