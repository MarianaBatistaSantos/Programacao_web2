<?php
require_once __DIR__ . '/api/auth/base.php';

if (!empty($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar | Controle Financeiro</title>
  <link rel="icon" href="assets/icone-controle.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/login.css">
  <script src="js/javascrip.js" defer></script>
</head>
<body class="login-pagina">
  <div class="login-layout">
    <div class="login-acesso">
      <main class="login-conteudo">
        <section aria-labelledby="titulo-formulario">
          <a class="logo-acesso logo-escrita" href="index.php" aria-label="Controle Financeiro, início">
            <span>controle<span class="logo-ponto">.</span></span>
            <span class="logo-subtitulo">financeiro</span>
          </a>
          <h1 id="titulo-formulario">Bom ter você de volta.</h1>
          <p class="login-descricao">Entre para acompanhar suas finanças.</p>

          <form action="api/auth/login_exe.php" method="post" data-formulario>
            <div class="campo campo-flutuante">
              <input type="text" id="login" name="login" placeholder=" " autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="50" required>
              <label for="login">Usuário</label>
            </div>

            <div class="campo campo-flutuante senha-controle">
              <input type="password" id="senha" name="senha" placeholder=" " autocomplete="current-password" required>
              <label for="senha">Senha</label>
              <button class="senha-olho" type="button" data-alternar-senha="senha" aria-label="Mostrar senha" aria-controls="senha" aria-pressed="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.6"/>
                  <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                  <path class="olho-risco" d="M4 4l16 16" stroke="currentColor" stroke-width="1.6"/>
                </svg>
              </button>
            </div>

            <button class="login-botao" type="submit" disabled>
              <span>Entrar na conta</span>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
            <p class="mensagem" role="status" aria-live="polite" data-mensagem></p>
          </form>

          <p class="login-cadastro">Primeira vez por aqui? <a href="cadastro.php">Crie sua conta</a></p>
        </section>
      </main>
    </div>

    <aside class="login-ilustracao" aria-label="Organização financeira">
      <img src="assets/ilustracao-financas-recorte.png" alt="Pessoa organizando suas finanças em uma mesa com caderno e calculadora" width="1024" height="1024" fetchpriority="high">
    </aside>
  </div>
</body>
</html>
