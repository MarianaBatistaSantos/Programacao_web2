<?php
require __DIR__ . '/../auth/verifica_login.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(['erro' => 'Use o método GET.'], 405);
}

$db = banco();
$resultado = $db->execute_query('SELECT id_categ, nome, tipo FROM categorias ORDER BY tipo, nome');
$categorias = [];

while ($linha = $resultado->fetch_assoc()) {
    $categorias[] = [
        'id'   => (int) $linha['id_categ'],
        'nome' => $linha['nome'],
        'tipo' => $linha['tipo'],
    ];
}
responder(['categorias' => $categorias]);