<?php
require __DIR__ . '/base.php';

$_SESSION = [];
session_destroy();
header('Location: /index.php', true, 303);
exit;
