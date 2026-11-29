<?php
require __DIR__ . '/../auth/verifica_login.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['erro' => 'Use o método POST.'], 405);
}

$db = banco();
$usuario = (int) $_SESSION['usuario'];
$id = (int) entrada('id');

if ($id <= 0) {
    responder(['erro' => 'Transação inválida.'], 422);
}

try {
    $db->execute_query('DELETE FROM transacoes WHERE id_tran = ? AND pk_user = ?', [$id, $usuario]);
}

catch (mysqli_sql_exception $erro) {
    responder(['erro' => 'Não foi possível excluir a transação.'], 500);
}

if ($db->affected_rows === 0) {
    responder(['erro' => 'Transação não encontrada.'], 404);
}
responder(['mensagem' => 'Transação excluída com sucesso.']);
