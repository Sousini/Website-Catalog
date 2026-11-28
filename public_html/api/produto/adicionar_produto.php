<?php
// api/produto/adicionar_produto.php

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

// Pedido maior que post_max_size: o PHP descarta tudo e $_POST vem vazio
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)
    && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    responder(false, 'A imagem é demasiado grande para o servidor (máx. 20 MB).');
}

/* ---------- RECEBER DADOS ---------- */
$nome    = trim($_POST['nome'] ?? '');
$secao   = trim($_POST['secao'] ?? '');
$tags    = (array) ($_POST['tags'] ?? []);
$subtags = (array) ($_POST['subtags'] ?? []);

/* ---------- VALIDAR ---------- */
if ($nome === '' || strlen($nome) > 300) {
    responder(false, 'Nome inválido');
}
if (!in_array($secao, ['brindes', 'artes-graficas'], true)) {
    responder(false, 'Escolhe a secção');
}
if (empty($_FILES['imagem'])) {
    responder(false, 'Escolhe uma imagem.');
}

/* ---------- IMAGEM (valida, reduz e cria miniatura) ---------- */
try {
    $filename = processar_imagem_upload($_FILES['imagem']);
} catch (Exception $e) {
    responder(false, $e->getMessage());
}

/* ---------- GRAVAR NA BASE DE DADOS ---------- */
$conn->begin_transaction();

try {
    $stmt = $conn->prepare("INSERT INTO produtos (nome, imagem, secao) VALUES (?, ?, ?)");
    if (!$stmt) throw new Exception('Erro na base de dados');
    $stmt->bind_param("sss", $nome, $filename, $secao);
    if (!$stmt->execute()) throw new Exception('Erro ao inserir produto');
    $produto_id = $stmt->insert_id;
    $stmt->close();

    if ($tags) {
        $stmtTag = $conn->prepare("INSERT INTO produto_tags (produto_id, tag_id) VALUES (?, ?)");
        if (!$stmtTag) throw new Exception('Erro na base de dados');
        foreach ($tags as $tag_id) {
            $tag_id = (int) $tag_id;
            $stmtTag->bind_param("ii", $produto_id, $tag_id);
            if (!$stmtTag->execute()) throw new Exception('Erro ao inserir tags');
        }
        $stmtTag->close();
    }

    if ($subtags) {
        $stmtSub = $conn->prepare("INSERT INTO produto_subtags (produto_id, subtag_id) VALUES (?, ?)");
        if (!$stmtSub) throw new Exception('Erro na base de dados');
        foreach ($subtags as $subtag_id) {
            $subtag_id = (int) $subtag_id;
            $stmtSub->bind_param("ii", $produto_id, $subtag_id);
            if (!$stmtSub->execute()) throw new Exception('Erro ao inserir subtags');
        }
        $stmtSub->close();
    }

    $conn->commit();
    responder(true, 'Produto adicionado com sucesso', ['produto_id' => $produto_id]);

} catch (Exception $e) {
    $conn->rollback();
    // não deixar a imagem perdida em uploads/
    apagar_imagem_produto($filename);
    responder(false, $e->getMessage());
}
