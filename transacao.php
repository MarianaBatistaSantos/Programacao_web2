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
    'pk_categ' => 0
];

if ($id > 0) {
    $transacao = $db->execute_query(
        'SELECT descricao, valor, datatran, pk_categ
         FROM transacoes
         WHERE id_tran = ? AND pk_user = ?',
        [$id, $idUsuario]
    )->fetch_assoc();

    if (!$transacao) {
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
}

$categorias = $db->execute_query(
    'SELECT id_categ, nome, tipo
     FROM categorias
     ORDER BY tipo, nome'
)->fetch_all(MYSQLI_ASSOC);

$titulo = $id > 0 ? 'Editar transação' : 'Nova transação';
$scripts = ['transacao.js'];
require __DIR__ . '/includes/topo.php';
?>

<section class="dash-painel">
    <h1><?= $titulo ?></h1>

    <form action="<?= BASE_URL ?>/api/transacoes/<?= $id > 0 ? 'editar' : 'inserir' ?>_exe.php" method="post" data-formulario-transacao>
        <?php if ($id > 0): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="campo">
            <label for="descricao">Descrição</label>
            <input type="text" id="descricao" name="descricao" maxlength="100" required value="<?= htmlspecialchars($transacao['descricao'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="campo">
            <label for="valor">Valor (R$)</label>
            <input type="number" id="valor" name="valor" min="0.01" max="99999999.99" step="0.01" required value="<?= htmlspecialchars((string) $transacao['valor'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="campo">
            <label for="data">Data</label>
            <input type="date" id="data" name="data" required value="<?= htmlspecialchars($transacao['datatran'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="campo">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria" required>
                <option value="">Escolha uma categoria</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= $categoria['id_categ'] ?>" <?= (int) $categoria['id_categ'] === (int) $transacao['pk_categ'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categoria['nome'], ENT_QUOTES, 'UTF-8') ?> (<?= $categoria['tipo'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="formulario-botoes">
            <a href="<?= BASE_URL ?>/dashboard.php">Cancelar</a>
            <button type="submit">Salvar transação</button>
        </div>

        <p class="mensagem" role="status" data-mensagem></p>
    </form>
</section>

<?php require __DIR__ . '/includes/rodape.php'; ?>