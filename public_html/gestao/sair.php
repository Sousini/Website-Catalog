<?php
require_once __DIR__ . '/../includes/sessao.php';
$_SESSION = [];
session_destroy();
header("Location: /gestao/login");
exit;
