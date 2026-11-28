<?php
// Atualiza nome, secção, tags, subtags e (opcionalmente) a imagem de um produto
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/imagens.php';

function responder($ok, $mensagem, $extra = [])
{
    echo json_encode(['success' => $ok, 'message' => $mensagem] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)
    && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    responder(false, 'A imagem é demasiado grande para o servidor (máx. 20 MB).');
}

$id      = (int) ($_POST['id'] ?? 0);
$nome    = trim($_POST['nome'] ?? '');
$secao   = trim($_POST['secao'] ?? '');
$tags    = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['tags'] ?? [])))));
$subtags = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['subtags'] ?? [])))));

if ($id <= 0)                                              responder(false, 'Produto inválido');
if ($nome === '' || strlen($nome) > 300)                   responder(false, 'Nome inválido');
if (!in_array($secao, ['brindes', 'artes-graficas'], true)) responder(false, 'Escolhe a secção');

// Imagem atual
$stmt = $conn->prepare("SELECT imagem FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($imagemAntiga);
if (!$stmt->fetch()) responder(false, 'Produto não encontrado');
$stmt->close();

// Nova imagem (opcional)
$imagemNova = null;
if (!empty($_FILES['imagem']) && ($_FILES['imagem']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    try {
        $imagemNova = processar_imagem_upload($_FILES['imagem']);
    } catch (Exception $e) {
        responder(false, $e->getMessage());
    }
}

$conn->begin_transaction();
try {
    $imagemFinal = $imagemNova ?? $imagemAntiga;

    $stmt = $conn->prepare("UPDATE produtos SET nome = ?, secao = ?, imagem = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nome, $secao, $imagemFinal, $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM produto_tags WHERE produto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM produto_subtags WHERE produto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    if ($tags) {
        $stmt = $conn->prepare("INSERT INTO produto_tags (produto_id, tag_id) VALUES (?, ?)");
        foreach ($tags as $tag_id) {
            $stmt->bind_param("ii", $id, $tag_id);
            $stmt->execute();
        }
        $stmt->close();
    }

    if ($subtags) {
        $stmt = $conn->prepare("INSERT INTO produto_subtags (produto_id, subtag_id) VALUES (?, ?)");
        foreach ($subtags as $subtag_id) {
            $stmt->bind_param("ii", $id, $subtag_id);
            $stmt->execute();
        }
        $stmt->close();
    }

    $conn->commit();

    // Só depois de gravado: apagar a imagem antiga se foi substituída
    if ($imagemNova && $imagemAntiga !== $imagemNova) {
        apagar_imagem_produto($imagemAntiga);
    }

    responder(true, 'Produto atualizado com sucesso', [
        'imagem'    => url_imagem($imagemFinal),
        'miniatura' => url_miniatura($imagemFinal),
    ]);

} catch (Exception $e) {
    $conn->rollback();
    if ($imagemNova) apagar_imagem_produto($imagemNova);
    error_log('editar_produto: ' . $e->getMessage());
    responder(false, 'Erro ao guardar as alterações. Tenta de novo.');
}
