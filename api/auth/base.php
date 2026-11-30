<?php
declare(strict_types=1);
session_start();
$caminhoScript = $_SERVER['SCRIPT_NAME'];
$posicaoApi = strpos($caminhoScript, '/api/');

if ($posicaoApi !== false) {
    $baseUrl = substr($caminhoScript, 0, $posicaoApi);
} else {
    $baseUrl = rtrim(dirname($caminhoScript), '/\\');
}
define('BASE_URL', $baseUrl);
function banco(): mysqli
{
    require __DIR__ . '/../bd/conectaBD.php';
    return $conn;
}

function entrada(string $nome): string
{
    return is_string($_POST[$nome] ?? null)
        ? $_POST[$nome]
        : '';
}
function responder(array $dados, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $dados,
        JSON_UNESCAPED_UNICODE
    );
    exit;
}
