<?php
require __DIR__ . '/../auth/verifica_login.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['erro' => 'Use o método POST.'], 405);
}

$db = banco();
$usuario = (int) $_SESSION['usuario'];
$id = (int) entrada('id');
$descricao = trim(entrada('descricao'));
$valorTexto = str_replace(',', '.', trim(entrada('valor')));
$data = trim(entrada('data'));
$categoria = (int) entrada('categoria');
$dataValida = DateTime::createFromFormat('Y-m-d', $data);
$dataValida = $dataValida && $dataValida->format('Y-m-d') === $data;

if (
    $id <= 0 ||
    $descricao === '' || mb_strlen($descricao) > 100 ||
    !is_numeric($valorTexto) || (float) $valorTexto <= 0 || (float) $valorTexto > 99999999.99 ||
    !$dataValida ||
    $categoria <= 0
) {
    responder(['erro' => 'Confira os campos: descrição, valor maior que zero, data e categoria.'], 422);
}

$valor = number_format((float) $valorTexto, 2, '.', '');
$existe = $db->execute_query(
    'SELECT id_tran FROM transacoes WHERE id_tran = ? AND pk_user = ?',
    [$id, $usuario]
)->fetch_assoc();

if (!$existe) {
    responder(['erro' => 'Transação não encontrada.'], 404);
}

try {
    $db->execute_query(
        'UPDATE transacoes SET descricao = ?, valor = ?, datatran = ?, pk_categ = ? WHERE id_tran = ? AND pk_user = ?',
        [$descricao, $valor, $data, $categoria, $id, $usuario]
    );
}

catch (mysqli_sql_exception $erro) {
    if ($erro->getCode() === 1452) {
        responder(['erro' => 'Categoria inválida.'], 422);
    }
    responder(['erro' => 'Não foi possível atualizar a transação.'], 500);
}
responder(['mensagem' => 'Transação atualizada com sucesso.']);
