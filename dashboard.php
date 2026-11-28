<?php
require __DIR__ . '/api/auth/verifica_login.php';
$db = banco();
$usuario = $db->execute_query('SELECT nome FROM usuarios WHERE id_user = ?', [$_SESSION['usuario']])->fetch_assoc();
if (!$usuario) {
    $_SESSION = [];
    header('Location: /index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visão geral | Controle Financeiro</title>
  <link rel="icon" href="/assets/icone-controle.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="/css/dashboard.css">
  <script src="/js/dashboard.js" defer></script>
</head>
<body class="dashboard">
  <header class="dash-topo">
    <div class="dash-navegacao">
      <a class="logo-acesso logo-escrita" href="/dashboard.php" aria-label="Controle Financeiro, visão geral">
        <span>controle<span class="logo-ponto">.</span></span>
        <span class="logo-subtitulo">financeiro</span>
      </a>

      <div class="usuario-menu">
        <button class="usuario-botao" type="button" aria-label="Menu do usuário" aria-expanded="false" aria-controls="usuario-dropdown" data-usuario-abrir>
          <i class="bi bi-person-circle" aria-hidden="true"></i>
          <span><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></span>
          <i class="bi bi-chevron-down usuario-seta" aria-hidden="true"></i>
        </button>

        <div class="usuario-dropdown" id="usuario-dropdown" hidden>
          <p class="usuario-nome"><?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?></p>
          <form action="/api/auth/logout.php" method="post">
            <button class="sair" type="submit">
              Sair da conta
              <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <main class="dash-conteudo">
    <section class="dash-titulo" aria-labelledby="titulo-pagina">
      <div>
        <p class="saudacao">Olá, <?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <h1 id="titulo-pagina">Suas finanças, com clareza.</h1>
        <p>Acompanhe o que entra, o que sai e o que fica.</p>
      </div>
      <div class="periodo">
        <label for="periodo">Período</label>
        <select id="periodo" name="periodo">
          <option value="2026-11">Novembro de 2026</option>
          <option value="2026-10">Outubro de 2026</option>
          <option value="2026-09">Setembro de 2026</option>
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
          <span class="contagem" data-contagem>0 registros</span>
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
              </tr>
            </thead>
            <tbody data-transacoes></tbody>
          </table>
        </div>

        <div class="dash-vazio-estado" data-vazio>
          <img src="/assets/ilustracao-vazio.svg" alt="" width="160" height="134" aria-hidden="true">
          <h3>Você ainda não tem nenhuma transação</h3>
          <p>Adicione sua primeira receita ou despesa para começar a acompanhar seu mês.</p>
          <a class="dash-botao-adicionar" href="/api/transacoes/inserir.php">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Adicionar transação
          </a>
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

    <footer class="dash-rodape">
      <span>controle. financeiro</span>
      <span>Uma visão mais simples do seu dinheiro.</span>
    </footer>
  </main>
</body>
</html>
