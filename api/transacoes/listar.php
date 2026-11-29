<?php
require __DIR__ . '/../auth/verifica_login.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(['erro' => 'Use o método GET.'], 405);
}

$db = banco();
$usuario = (int) $_SESSION['usuario'];
$where = 'WHERE t.pk_user = ?';
$params = [$usuario];
$periodo = $_GET['periodo'] ?? '';

if (is_string($periodo) && preg_match('/^\d{4}-\d{2}$/', $periodo)) {
    $where .= " AND DATE_FORMAT(t.datatran, '%Y-%m') = ?";
    $params[] = $periodo;
}

$idTran = $_GET['id'] ?? '';

if (is_string($idTran) && ctype_digit($idTran)) {
    $where .= ' AND t.id_tran = ?';
    $params[] = (int) $idTran;
}

$sql = "SELECT t.id_tran, t.descricao, t.valor, t.datatran, t.pk_categ,
               c.nome AS categoria, c.tipo
        FROM transacoes t
        JOIN categorias c ON c.id_categ = t.pk_categ
        $where
        ORDER BY t.datatran DESC, t.id_tran DESC";

$resultado = $db->execute_query($sql, $params);
$transacoes = [];
$receitas = 0.0;
$despesas = 0.0;
$qtdReceitas = 0;
$qtdDespesas = 0;
$porCategoria = [];

while ($linha = $resultado->fetch_assoc()) {
    $valor = (float) $linha['valor'];

    $transacoes[] = [
        'id'           => (int) $linha['id_tran'],
        'descricao'    => $linha['descricao'],
        'valor'        => $valor,
        'data'         => $linha['datatran'],
        'id_categoria' => (int) $linha['pk_categ'],
        'categoria'    => $linha['categoria'],
        'tipo'         => $linha['tipo'],
    ];

    if ($linha['tipo'] === 'receita') {
        $receitas += $valor;
        $qtdReceitas++;
    }
    else {
        $despesas += $valor;
        $qtdDespesas++;
        $porCategoria[$linha['categoria']] = ($porCategoria[$linha['categoria']] ?? 0) + $valor;
    }
}

arsort($porCategoria);
$categorias = [];
foreach ($porCategoria as $nome => $total) {
    $categorias[] = ['categoria' => $nome, 'total' => round($total, 2)];
}

responder([
    'transacoes' => $transacoes,
    'resumo' => [
        'receitas'         => round($receitas, 2),
        'despesas'         => round($despesas, 2),
        'saldo'            => round($receitas - $despesas, 2),
        'qtd_receitas'     => $qtdReceitas,
        'qtd_despesas'     => $qtdDespesas,
        'despesas_por_categoria' => $categorias,
    ],
]);
