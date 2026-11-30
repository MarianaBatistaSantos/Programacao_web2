<?php
require __DIR__ . '/api/auth/verifica_login.php';

$nomesMeses = [
    'janeiro', 'fevereiro', 'março',
    'abril', 'maio', 'junho',
    'julho', 'agosto', 'setembro',
    'outubro', 'novembro', 'dezembro'
];

$mesAtual = new DateTimeImmutable('first day of this month');

$titulo = 'Visão geral';
$scripts = ['dashboard.js'];
require __DIR__ . '/includes/topo.php';
?>

    <section class="dash-titulo" aria-labelledby="titulo-pagina">
      <div>
        <p class="saudacao">Olá, <?= $nome ?>.</p>
        <h1 id="titulo-pagina">Suas finanças, com clareza.</h1>
        <p>Acompanhe o que entra, o que sai e o que fica.</p>
      </div>
      <div class="periodo">
        <label for="periodo">Período</label>
        <select id="periodo" name="periodo">
          <?php for ($i = 0; $i < 12; $i++):
              $mes = $mesAtual->modify("-$i month"); ?>
            <option value="<?= $mes->format('Y-m') ?>"><?= ucfirst($nomesMeses[(int) $mes->format('n') - 1]) ?> de <?= $mes->format('Y') ?></option>
          <?php endfor; ?>
          <option value="todos">Todos os períodos</option>
        </select>
      </div>
    </section>

    <section class="resumo-financeiro" aria-label="Resumo financeiro do período" aria-live="polite">
      <article class="saldo">
        <span>Saldo do período</span>
        <strong data-saldo>R$ 0,00</strong>
        <p>Receitas menos despesas</p>
      </article>

      <article class="card-receita">
        <span>Receitas</span>
        <strong data-receitas>R$ 0,00</strong>
        <p data-quantidade-receitas>0 entradas no período</p>
      </article>

      <article class="card-despesa">
        <span>Despesas</span>
        <strong data-despesas>R$ 0,00</strong>
        <p data-quantidade-despesas>0 saídas no período</p>
      </article>
    </section>

    <div class="dash-grade">
      <section class="dash-painel movimentacoes" id="movimentacoes" aria-labelledby="titulo-movimentacoes">
        <div class="painel-topo">
          <div>
            <h2 id="titulo-movimentacoes">Movimentações</h2>
            <p>Os registros do seu mês.</p>
          </div>
          <div class="painel-topo-acoes">
            <span class="contagem" data-contagem>0 registros</span>
            <button class="dash-botao-adicionar" type="button" data-nova-transacao>
              <i class="bi bi-plus-lg" aria-hidden="true"></i>
              Nova transação
            </button>
          </div>
        </div>

        <p class="dash-feedback" role="status" aria-live="polite" data-feedback hidden></p>

        <div class="filtros-movimentacoes">
          <div>
            <label class="sr-only" for="busca">Buscar movimentação</label>
            <input id="busca" type="search" placeholder="Buscar descrição ou categoria">
          </div>
          <div>
            <label class="sr-only" for="tipo">Tipo de movimentação</label>
            <select id="tipo">
              <option value="todos">Todos os tipos</option>
              <option value="receita">Receitas</option>
              <option value="despesa">Despesas</option>
            </select>
          </div>
        </div>

        <div class="tabela-container" data-tabela hidden>
          <table>
            <caption class="sr-only">Movimentações no período selecionado</caption>
            <thead>
              <tr>
                <th scope="col">Descrição</th>
                <th scope="col">Data</th>
                <th scope="col">Valor</th>
                <th scope="col">Ações</th>
              </tr>
            </thead>
            <tbody data-transacoes></tbody>
          </table>
        </div>

        <div class="dash-vazio-estado" data-vazio>
          <img src="assets/ilustracao-vazio.svg" alt="" width="160" height="134" aria-hidden="true">
          <h3 data-vazio-titulo>Você ainda não tem nenhuma transação</h3>
          <p data-vazio-texto>Adicione sua primeira receita ou despesa para começar a acompanhar seu mês.</p>
          <button class="dash-botao-adicionar" type="button" data-nova-transacao data-botao-vazio>
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Adicionar transação
          </button>
        </div>

        <p class="resultado-busca sr-only" role="status" data-resultado></p>
      </section>

      <aside class="dash-painel categorias" aria-labelledby="titulo-categorias">
        <div class="painel-topo">
          <div>
            <h2 id="titulo-categorias">Para onde foi?</h2>
            <p>Despesas por categoria.</p>
          </div>
        </div>
        <div class="lista-categorias" data-categorias>
          <p class="dash-vazio">Nenhuma despesa neste período.</p>
        </div>
        <div class="nota-categorias">
          <i class="bi bi-pie-chart" aria-hidden="true"></i>
          <p>Conhecer seus gastos é o primeiro passo para planejar o próximo mês.</p>
        </div>
      </aside>
    </div>

    <dialog class="dash-modal" id="modal-transacao" aria-labelledby="modal-titulo">
      <div class="modal-cabecalho">
        <h2 id="modal-titulo">Nova transação</h2>
        <button class="modal-fechar" type="button" aria-label="Fechar janela" data-fechar-modal>
          <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
      </div>

      <form id="form-transacao" method="post">
        <input type="hidden" id="transacao-id" name="id">

        <div class="campo">
          <label for="transacao-descricao">Descrição</label>
          <input type="text" id="transacao-descricao" name="descricao" placeholder="Ex.: Salário, Mercado, Aluguel" maxlength="100" required>
        </div>

        <div class="modal-linha">
          <div class="campo">
            <label for="transacao-tipo">Tipo</label>
            <select id="transacao-tipo" required>
              <option value="despesa">Despesa</option>
              <option value="receita">Receita</option>
            </select>
          </div>

          <div class="campo">
            <label for="transacao-categoria">Categoria</label>
            <select id="transacao-categoria" name="categoria" required>
              <option value="">Selecione</option>
            </select>
          </div>
        </div>

        <div class="modal-linha">
          <div class="campo">
            <label for="transacao-valor">Valor (R$)</label>
            <input type="number" id="transacao-valor" name="valor" placeholder="0,00" min="0.01" max="99999999.99" step="0.01" required>
          </div>

          <div class="campo">
            <label for="transacao-data">Data</label>
            <input type="date" id="transacao-data" name="data" required>
          </div>
        </div>

        <p class="mensagem" role="alert" data-estado="erro" data-erro-modal></p>

        <div class="modal-acoes">
          <button class="botao-secundario" type="button" data-fechar-modal>Cancelar</button>
          <button class="botao-primario" type="submit" data-salvar-transacao>Salvar</button>
        </div>
      </form>
    </dialog>

    <dialog class="dash-modal modal-pequeno" id="modal-excluir" aria-labelledby="modal-excluir-titulo">
      <div class="modal-cabecalho">
        <h2 id="modal-excluir-titulo">Excluir transação</h2>
        <button class="modal-fechar" type="button" aria-label="Fechar janela" data-fechar-excluir>
          <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
      </div>

      <p class="modal-texto">Tem certeza que deseja excluir <strong data-excluir-nome></strong>?</p>
      <p class="mensagem" role="alert" data-estado="erro" data-erro-excluir></p>

      <div class="modal-acoes">
        <button class="botao-secundario" type="button" data-fechar-excluir>Cancelar</button>
        <button class="botao-perigo" type="button" data-confirmar-excluir>Excluir</button>
      </div>
    </dialog>

<?php require __DIR__ . '/includes/rodape.php'; ?>
