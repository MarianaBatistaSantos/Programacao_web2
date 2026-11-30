<?php
require __DIR__ . '/base.php';

$_SESSION = [];
session_destroy();

header('Location: ' . BASE_URL . '/index.php', true, 303);
exit;
