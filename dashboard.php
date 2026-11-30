<?php
require __DIR__ . '/api/auth/verifica_login.php';
$db = banco();
$usuario = $db->execute_query('SELECT nome FROM usuarios WHERE id_user = ?', [$_SESSION['usuario']])->fetch_assoc();
if (!$usuario) {
    $_SESSION = [];
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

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


  <p class="aviso" role="status" data-aviso hidden></p>

    <section class="dash-titulo" aria-labelledby="titulo-pagina">
      <div>
        <p class="saudacao">Olá, <?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <h1 id="titulo-pagina">Suas finanças, com clareza.</h1>
        <p>Acompanhe o que entra, o que sai e o que fica.</p>
      </div>
      <div class="periodo">
        <label for="periodo">Período</label>

        <select id="periodo" name="periodo">

          <?php for ($i = 0; $i < 12; $i++):
              $mes = $mesAtual->modify("-$i month"); ?>
              <option value="<?= $mes->format('Y-m') ?>">
                <?= ucfirst( $nomesMeses[(int) $mes->format('n') - 1]) ?>
                de <?= $mes->format('Y') ?>
              </option>
          <?php endfor; ?>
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
      <div class="painel-acoes">
        <span class="contagem" data-contagem>0 registros</span>
        <a class="dash-botao-adicionar" href="<?= BASE_URL ?>/transacao.php">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
         Adicionar
        </a>
      </div>
  </div>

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

        <div class="tabela-container" hidden>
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
        <p class="dash-vazio" data-sem-resultado hidden>
          Nenhuma movimentação encontrada com esse filtro.
        </p>
        <div class="dash-vazio-estado" data-vazio>
          <img src="assets/ilustracao-vazio.svg" alt="" width="160" height="134" aria-hidden="true">
          <h3>Você ainda não tem nenhuma transação</h3>
          <p>Adicione sua primeira receita ou despesa para começar a acompanhar seu mês.</p>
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

    <dialog class="janela" id="janela-excluir">
      <h2>Excluir transação?</h2>
      <p>
        Você vai apagar
        <strong data-excluir-descricao></strong>.
        Essa ação não pode ser desfeita.
      </p>
      <div class="janela-botoes">
        <button type="button" data-cancelar>
            Cancelar
        </button>
        <button type="button" data-confirmar-exclusao>
            Excluir
        </button>
      </div>
    </dialog>

    <?php require __DIR__ . '/includes/rodape.php'; ?>
