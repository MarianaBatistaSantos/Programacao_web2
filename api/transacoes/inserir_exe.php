<?php
require __DIR__ . '/../auth/verifica_login.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['erro' => 'Use o método POST.'], 405);
}

$db = banco();
$usuario = (int) $_SESSION['usuario']; 
$descricao = trim(entrada('descricao'));
$valorTexto = str_replace(',', '.', trim(entrada('valor')));
$data = trim(entrada('data'));
$categoria = (int) entrada('categoria');
$dataValida = DateTime::createFromFormat('Y-m-d', $data);
$dataValida = $dataValida && $dataValida->format('Y-m-d') === $data;

if (
    $descricao === '' || mb_strlen($descricao) > 100 ||
    !is_numeric($valorTexto) || (float) $valorTexto <= 0 || (float) $valorTexto > 99999999.99 ||
    !$dataValida ||
    $categoria <= 0
)
{
    responder(['erro' => 'Confira os campos: descrição, valor maior que zero, data e categoria.'], 422);
}
$valor = number_format((float) $valorTexto, 2, '.', ''); // 2 casas decimais
try {
    $db->execute_query(
        'INSERT INTO transacoes (descricao, valor, datatran, pk_categ, pk_user) VALUES (?, ?, ?, ?, ?)',
        [$descricao, $valor, $data, $categoria, $usuario]
    );
}
catch (mysqli_sql_exception $erro) {
    if ($erro->getCode() === 1452) {
        responder(['erro' => 'Categoria inválida.'], 422);
    }
    responder(['erro' => 'Não foi possível salvar a transação.'], 500);
}
responder(['mensagem' => 'Transação cadastrada com sucesso.', 'id' => $db->insert_id], 201);
