<?php
require_once __DIR__ . '/base.php';

if (empty($_SESSION['usuario'])) {
    header('Location: /index.php');
    exit;
}
