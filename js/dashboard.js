const reais = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

const seletorPeriodo = document.querySelector('#periodo');
const campoBusca = document.querySelector('#busca');
const seletorTipo = document.querySelector('#tipo');
const corpoTabela = document.querySelector('[data-transacoes]');
const tabela = document.querySelector('.tabela-container');
const estadoVazio = document.querySelector('[data-vazio]');
const semResultado = document.querySelector('[data-sem-resultado]');
const contagem = document.querySelector('[data-contagem]');
const resultadoBusca = document.querySelector('[data-resultado]');
const listaCategorias = document.querySelector('[data-categorias]');
const aviso = document.querySelector('[data-aviso]');
const janelaExcluir = document.querySelector('#janela-excluir');
const botaoConfirmar = document.querySelector('[data-confirmar-exclusao]');

let transacoes = [];
let idParaExcluir = 0;


function criar(tag, classe, texto) {
  const elemento = document.createElement(tag);
  if (classe) elemento.className = classe;
  if (texto !== undefined) elemento.textContent = texto;
  return elemento;
}

function plural(quantidade, singular, mais) {
  return quantidade + ' ' + (quantidade === 1 ? singular : mais);
}

function mostrarAviso(texto, estado) {
  aviso.textContent = texto;
  aviso.dataset.estado = estado;
  aviso.hidden = false;
}

async function chamar(url, opcoes) {
  const resposta = await fetch(url, opcoes);
  if (resposta.redirected) {
    window.location.assign('index.php');
    throw new Error('Sessão expirada.');
  }
  const dados = await resposta.json();
  if (!resposta.ok) throw new Error(dados.erro || 'Não foi possível concluir. Tente novamente.');
  return dados;
}

function mostrarErro(erro) {
  mostrarAviso(erro instanceof TypeError ? 'Falha de conexão. Tente novamente.' : erro.message, 'erro');
}

function desenharResumo(resumo) {
  document.querySelector('[data-saldo]').textContent = reais.format(resumo.saldo);
  document.querySelector('[data-receitas]').textContent = reais.format(resumo.receitas);
  document.querySelector('[data-despesas]').textContent = reais.format(resumo.despesas);
  document.querySelector('[data-quantidade-receitas]').textContent = plural(resumo.qtd_receitas, 'entrada', 'entradas') + ' no período';
  document.querySelector('[data-quantidade-despesas]').textContent = plural(resumo.qtd_despesas, 'saída', 'saídas') + ' no período';
}

function desenharCategorias(categorias, totalDespesas) {
  listaCategorias.replaceChildren();
  if (categorias.length === 0) {
    listaCategorias.append(criar('p', 'dash-vazio', 'Nenhuma despesa neste período.'));
    return;
  }
  categorias.forEach(({ categoria, total }) => {
    const cabecalho = criar('div', 'categoria-cabecalho');
    cabecalho.append(criar('span', '', categoria), criar('span', '', reais.format(total)));

    const barra = criar('progress', 'categoria-barra');
    barra.max = totalDespesas;
    barra.value = total;

    const item = criar('div');
    item.append(cabecalho, barra);
    listaCategorias.append(item);
  });
}

function criarLinha(transacao) {
  const celulaDescricao = criar('td');
  celulaDescricao.append(
    criar('span', 'transacao-descricao', transacao.descricao),
    criar('span', 'transacao-categoria', transacao.categoria)
  );

  const valor = transacao.tipo === 'despesa' ? -transacao.valor : transacao.valor;
  const celulaValor = criar('td');
  celulaValor.append(criar('span', 'valor-transacao ' + transacao.tipo, reais.format(valor)));

  const editar = criar('a', 'btn-icone');
  editar.href = 'transacao.php?id=' + transacao.id;
  editar.setAttribute('aria-label', 'Editar ' + transacao.descricao);
  editar.append(criar('i', 'bi bi-pencil'));

  const excluir = criar('button', 'btn-icone perigo');
  excluir.type = 'button';
  excluir.setAttribute('aria-label', 'Excluir ' + transacao.descricao);
  excluir.append(criar('i', 'bi bi-trash'));
  excluir.addEventListener('click', () => {
    idParaExcluir = transacao.id;
    janelaExcluir.querySelector('[data-excluir-descricao]').textContent = transacao.descricao;
    janelaExcluir.showModal();
  });

  const acoes = criar('div', 'acoes-transacao');
  acoes.append(editar, excluir);
  const celulaAcoes = criar('td');
  celulaAcoes.append(acoes);

  const linha = criar('tr');
  linha.append(celulaDescricao, criar('td', '', transacao.data.split('-').reverse().join('/')), celulaValor, celulaAcoes);
  return linha;
}

function desenharTabela() {
  const termo = campoBusca.value.trim().toLowerCase();
  const tipo = seletorTipo.value;
  const visiveis = transacoes.filter((t) =>
    (tipo === 'todos' || t.tipo === tipo) &&
    (t.descricao + ' ' + t.categoria).toLowerCase().includes(termo)
  );

  tabela.hidden = visiveis.length === 0;
  estadoVazio.hidden = transacoes.length > 0;
  semResultado.hidden = transacoes.length === 0 || visiveis.length > 0;
  contagem.textContent = plural(visiveis.length, 'registro', 'registros');
  resultadoBusca.textContent = plural(visiveis.length, 'registro encontrado', 'registros encontrados');
  corpoTabela.replaceChildren(...visiveis.map(criarLinha));
}

async function carregar() {
  try {
    const dados = await chamar('api/transacoes/listar.php?periodo=' + seletorPeriodo.value);
    transacoes = dados.transacoes;
    desenharResumo(dados.resumo);
    desenharCategorias(dados.resumo.despesas_por_categoria, dados.resumo.despesas);
    desenharTabela();
  } catch (erro) {
    mostrarErro(erro);
  }
}

async function excluir() {
  botaoConfirmar.disabled = true;
  try {
    const dados = new FormData();
    dados.set('id', idParaExcluir);
    const resultado = await chamar('api/transacoes/excluir_exe.php', { method: 'POST', body: dados });
    mostrarAviso(resultado.mensagem, 'sucesso');
    await carregar();
  } catch (erro) {
    mostrarErro(erro);
  } finally {
    janelaExcluir.close();
    botaoConfirmar.disabled = false;
  }
}

seletorPeriodo.addEventListener('change', carregar);
campoBusca.addEventListener('input', desenharTabela);
seletorTipo.addEventListener('change', desenharTabela);
botaoConfirmar.addEventListener('click', excluir);
janelaExcluir.querySelector('[data-cancelar]').addEventListener('click', () => janelaExcluir.close());

if (new URLSearchParams(window.location.search).get('aviso') === 'salvo') {
  mostrarAviso('Transação salva com sucesso.', 'sucesso');
  window.history.replaceState(null, '', window.location.pathname);
}

carregar();

