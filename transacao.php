<?php
require __DIR__ . '/api/auth/verifica_login.php';

$db = banco();
$idUsuario = (int) $_SESSION['usuario'];
$id = is_string($_GET['id'] ?? null) && ctype_digit($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$transacao = [
    'descricao' => '',
    'valor' => '',
    'datatran' => date('Y-m-d'),
    'pk_categ' => 0,
    'tipo' => 'despesa',
];

if ($id > 0) {
    $encontrada = $db->execute_query(
        'SELECT t.descricao, t.valor, t.datatran, t.pk_categ, c.tipo
         FROM transacoes t
         JOIN categorias c ON c.id_categ = t.pk_categ
         WHERE t.id_tran = ? AND t.pk_user = ?',
        [$id, $idUsuario]
    )->fetch_assoc();

    if (!$encontrada) {
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
    $transacao = $encontrada;
}

$categorias = $db->execute_query(
    'SELECT id_categ AS id, nome, tipo
     FROM categorias
     ORDER BY tipo, nome'
)->fetch_all(MYSQLI_ASSOC);

$categoriasJson = htmlspecialchars(
    json_encode($categorias, JSON_UNESCAPED_UNICODE),
    ENT_QUOTES,
    'UTF-8'
);

$titulo = $id > 0 ? 'Editar transação' : 'Nova transação';
$scripts = ['transacao.js'];
require __DIR__ . '/includes/topo.php';
?>

    <section class="dash-painel transacao-painel" aria-labelledby="titulo-transacao">
      <div class="modal-cabecalho">
        <h1 id="titulo-transacao"><?= $titulo ?></h1>
        <a class="modal-fechar" href="dashboard.php" aria-label="Voltar para visão geral">
          <i class="bi bi-x-lg" aria-hidden="true"></i>
        </a>
      </div>

      <form
        action="api/transacoes/<?= $id > 0 ? 'editar' : 'inserir' ?>_exe.php"
        method="post"
        data-formulario-transacao
        data-categorias="<?= $categoriasJson ?>"
        data-categoria-inicial="<?= (int) $transacao['pk_categ'] ?>"
      >
        <?php if ($id > 0): ?>
          <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="campo">
          <label for="descricao">Descrição</label>
          <input type="text" id="descricao" name="descricao" placeholder="Ex.: Salário, Mercado, Aluguel" maxlength="100" required value="<?= htmlspecialchars($transacao['descricao'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="modal-linha">
          <div class="campo">
            <label for="tipo-transacao">Tipo</label>
            <select id="tipo-transacao" required>
              <option value="despesa" <?= $transacao['tipo'] === 'despesa' ? 'selected' : '' ?>>Despesa</option>
              <option value="receita" <?= $transacao['tipo'] === 'receita' ? 'selected' : '' ?>>Receita</option>
            </select>
          </div>

          <div class="campo">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria" required>
              <option value="">Selecione</option>
            </select>
          </div>
        </div>

        <div class="modal-linha">
          <div class="campo">
            <label for="valor">Valor (R$)</label>
            <input type="number" id="valor" name="valor" placeholder="0,00" min="0.01" max="99999999.99" step="0.01" required value="<?= htmlspecialchars((string) $transacao['valor'], ENT_QUOTES, 'UTF-8') ?>">
          </div>

          <div class="campo">
            <label for="data">Data</label>
            <input type="date" id="data" name="data" required value="<?= htmlspecialchars($transacao['datatran'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>

        <p class="mensagem" role="status" data-mensagem></p>

        <div class="modal-acoes">
          <a class="botao-secundario" href="dashboard.php">Cancelar</a>
          <button class="botao-primario" type="submit">Salvar</button>
        </div>
      </form>
    </section>

<?php require __DIR__ . '/includes/rodape.php'; ?>
