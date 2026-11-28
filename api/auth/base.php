<?php
declare(strict_types=1);
session_start();

function banco(): mysqli
{
    require __DIR__ . '/../bd/conectaBD.php';
    return $conn;
}

function entrada(string $nome): string
{
    return is_string($_POST[$nome] ?? null) ? $_POST[$nome] : '';
}

function responder(array $dados, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}
