<?php
require __DIR__ . '/base.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['erro' => 'Use o método POST.'], 405);
}

$db = banco();
$login = trim(entrada('login'));
$senha = entrada('senha');

$usuario = $db->execute_query('SELECT id_user, senha FROM usuarios WHERE login = ?', [$login])->fetch_assoc();

if (!$usuario || !password_verify($senha, $usuario['senha'])) {
    responder(['erro' => 'Usuário ou senha inválidos.'], 401);
}

session_regenerate_id(true);
$_SESSION['usuario'] = (int) $usuario['id_user'];

responder([
    'redirecionar' => BASE_URL . '/dashboard.php'
]);
