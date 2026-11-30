<?php
require __DIR__ . '/base.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['erro' => 'Use o método POST.'], 405);
}

$db = banco();
$nome = trim(entrada('nome'));
$login = trim(entrada('login'));
$senha = entrada('senha');

if (
    mb_strlen($nome) < 2 || mb_strlen($nome) > 50 ||
    !preg_match('/^[A-Za-z0-9_]{3,50}$/', $login) ||
    mb_strlen($senha) < 8 || strlen($senha) > 72 ||
    !preg_match('/[A-Z]/', $senha) ||
    !preg_match('/[a-z]/', $senha) ||
    !preg_match('/[0-9]/', $senha) ||
    $senha !== entrada('confirmar_senha')
) {
    responder(['erro' => 'Confira os dados preenchidos e os requisitos da senha.'], 422);
}

try {
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $db->execute_query('INSERT INTO usuarios (nome, login, senha) VALUES (?, ?, ?)', [$nome, $login, $hash]);
} catch (mysqli_sql_exception $erro) {
    if ($erro->getCode() === 1062) {
        responder(['erro' => 'Escolha outro nome de usuário.'], 409);
    }
    responder(['erro' => 'Não foi possível concluir o cadastro.'], 500);
}

session_regenerate_id(true);
$_SESSION['usuario'] = (int) $db->insert_id;

responder([
    'redirecionar' => BASE_URL . '/dashboard.php'
], 201);
