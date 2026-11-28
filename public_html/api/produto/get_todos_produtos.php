<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/imagens.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode([]);
    exit;
}

$result = $conn->query("SELECT id, nome, imagem, secao FROM produtos ORDER BY id DESC");

$produtos = [];
while ($row = $result->fetch_assoc()) {
    $row['miniatura'] = url_miniatura($row['imagem']);
    $row['imagem'] = url_imagem($row['imagem']);
    $produtos[] = $row;
}

echo json_encode($produtos);
exit;