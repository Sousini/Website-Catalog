<?php
// Devolve um produto com as tags e subtags (ids) para o formulário de edição
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/imagens.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Produto inválido'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $conn->prepare("SELECT id, nome, imagem, secao FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($pid, $nome, $imagem, $secao);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Produto não encontrado'], JSON_UNESCAPED_UNICODE);
    exit;
}
$stmt->close();

$tags = [];
$stmt = $conn->prepare("SELECT tag_id FROM produto_tags WHERE produto_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($tid);
while ($stmt->fetch()) $tags[] = (int) $tid;
$stmt->close();

$subtags = [];
$stmt = $conn->prepare("SELECT subtag_id FROM produto_subtags WHERE produto_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($sid);
while ($stmt->fetch()) $subtags[] = (int) $sid;
$stmt->close();

echo json_encode([
    'success'   => true,
    'produto'   => [
        'id'        => (int) $pid,
        'nome'      => $nome,
        'secao'     => $secao,
        'imagem'    => url_imagem($imagem),
        'miniatura' => url_miniatura($imagem),
        'tags'      => $tags,
        'subtags'   => $subtags,
    ],
], JSON_UNESCAPED_UNICODE);
