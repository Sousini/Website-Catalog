<?php
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/imagens.php';

if (!isset($conn)) {
    die(json_encode(['success' => false, 'error' => 'Erro de ligação à base de dados']));
}

/*
|--------------------------------------------------------------------------
| VERIFICAR LOGIN
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

/*
|--------------------------------------------------------------------------
| RECEBER IDS
|--------------------------------------------------------------------------
*/
$raw = $_POST['ids'] ?? '';

if (!$raw) {
    echo json_encode(['success' => false, 'error' => 'Nenhum produto selecionado']);
    exit;
}

$ids = json_decode($raw, true);

if (!is_array($ids) || empty($ids)) {
    echo json_encode(['success' => false, 'error' => 'IDs inválidos']);
    exit;
}

$ids = array_map('intval', $ids);
$ids = array_filter($ids, fn($id) => $id > 0);
$ids = array_values($ids);

if (empty($ids)) {
    echo json_encode(['success' => false, 'error' => 'IDs inválidos']);
    exit;
}

/*
|--------------------------------------------------------------------------
| BUSCAR IMAGENS ANTES DE APAGAR
|--------------------------------------------------------------------------
*/
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$types = str_repeat('i', count($ids));

$stmt = $conn->prepare("SELECT imagem FROM produtos WHERE id IN ($placeholders)");
$stmt->bind_param($types, ...$ids);
$stmt->execute();

$imagem_col = null;
$stmt->bind_result($imagem_col);

$imagens = [];
while ($stmt->fetch()) {
    $imagens[] = $imagem_col;
}
$stmt->close();

/*
|--------------------------------------------------------------------------
| TRANSAÇÃO
|--------------------------------------------------------------------------
*/
$conn->begin_transaction();

try {
    $stmt = $conn->prepare("DELETE FROM produto_tags WHERE produto_id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    if (!$stmt->execute()) throw new Exception('Erro ao remover tags');
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM produto_subtags WHERE produto_id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    if (!$stmt->execute()) throw new Exception('Erro ao remover subtags');
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM produtos WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    if (!$stmt->execute()) throw new Exception('Erro ao remover produtos');
    $stmt->close();

    $conn->commit();

    // Apagar imagem grande + miniatura após commit bem-sucedido
    foreach ($imagens as $imagem) {
        apagar_imagem_produto($imagem);
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

exit;