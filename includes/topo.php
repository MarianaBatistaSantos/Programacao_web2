<?php
require_once __DIR__ . '/../api/auth/verifica_login.php';

$usuario = banco()->execute_query('SELECT nome FROM usuarios WHERE id_user = ?', [$_SESSION['usuario']])->fetch_assoc();
if (!$usuario) {
    $_SESSION = [];
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
$nome = htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8');
$scripts = $scripts ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $titulo ?> | Controle Financeiro</title>
  <link rel="icon" href="assets/icone-controle.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <script src="js/menu.js" defer></script>
<?php foreach ($scripts as $arquivo): ?>
  <script src="js/<?= $arquivo ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="dashboard">
  <header class="dash-topo">
    <div class="dash-navegacao">
      <a class="logo-acesso logo-escrita" href="dashboard.php" aria-label="Controle Financeiro, visão geral">
        <span>controle<span class="logo-ponto">.</span></span>
        <span class="logo-subtitulo">financeiro</span>
      </a>

      <div class="usuario-menu">
        <button class="usuario-botao" type="button" aria-label="Menu do usuário" aria-expanded="false" aria-controls="usuario-dropdown" data-usuario-abrir>
          <i class="bi bi-person-circle" aria-hidden="true"></i>
          <span><?= $nome ?></span>
          <i class="bi bi-chevron-down usuario-seta" aria-hidden="true"></i>
        </button>

        <div class="usuario-dropdown" id="usuario-dropdown" hidden>
          <p class="usuario-nome"><?= $nome ?></p>
          <form action="api/auth/logout.php" method="post">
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
