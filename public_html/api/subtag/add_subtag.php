<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/api.php';

$nome = nome_valido($_POST['nome'] ?? '');
$tag_id = (int) ($_POST['tag_id'] ?? 0);
if (!$nome) json_erro('Escreve um nome para a subtag (máx. 100 caracteres).');
if ($tag_id <= 0) json_erro('Escolhe a tag pai.');

$stmt = $conn->prepare("SELECT id FROM tags WHERE id = ?");
$stmt->bind_param("i", $tag_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) json_erro('A tag pai não existe.');
$stmt->close();

$stmt = $conn->prepare("SELECT id FROM subtags WHERE tag_id = ? AND LOWER(nome) = LOWER(?) LIMIT 1");
$stmt->bind_param("is", $tag_id, $nome);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) json_erro('Essa tag já tem uma subtag com esse nome.');
$stmt->close();

$stmt = $conn->prepare("INSERT INTO subtags (nome, tag_id) VALUES (?, ?)");
$stmt->bind_param("si", $nome, $tag_id);
$stmt->execute();
json_ok(['id' => $stmt->insert_id, 'nome' => $nome, 'tag_id' => $tag_id]);
