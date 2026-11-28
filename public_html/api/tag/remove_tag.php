<?php
// Apaga uma tag, as subtags dela e as ligações aos produtos (os produtos ficam)
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/api.php';

$id = (int) ($_POST['tag_id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) json_erro('Tag inválida.');

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("DELETE FROM produto_subtags WHERE subtag_id IN (SELECT id FROM subtags WHERE tag_id = ?)");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();

    $stmt = $conn->prepare("DELETE FROM subtags WHERE tag_id = ?");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();

    $stmt = $conn->prepare("DELETE FROM produto_tags WHERE tag_id = ?");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();

    $stmt = $conn->prepare("DELETE FROM tags WHERE id = ?");
    $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close();

    $conn->commit();
    json_ok();
} catch (Exception $e) {
    $conn->rollback();
    error_log('remove_tag: ' . $e->getMessage());
    json_erro('Erro ao apagar a tag.');
}
