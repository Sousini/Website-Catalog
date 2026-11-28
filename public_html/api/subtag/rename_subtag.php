<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/api.php';

$id = (int) ($_POST['id'] ?? 0);
$nome = nome_valido($_POST['nome'] ?? '');
if ($id <= 0) json_erro('Subtag inválida.');
if (!$nome) json_erro('Escreve um nome para a subtag (máx. 100 caracteres).');

$stmt = $conn->prepare("SELECT tag_id FROM subtags WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($tag_id);
if (!$stmt->fetch()) json_erro('Subtag não encontrada.');
$stmt->close();

$stmt = $conn->prepare("SELECT id FROM subtags WHERE tag_id = ? AND LOWER(nome) = LOWER(?) AND id <> ? LIMIT 1");
$stmt->bind_param("isi", $tag_id, $nome, $id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) json_erro('Essa tag já tem uma subtag com esse nome.');
$stmt->close();

$stmt = $conn->prepare("UPDATE subtags SET nome = ? WHERE id = ?");
$stmt->bind_param("si", $nome, $id);
$stmt->execute();
json_ok(['id' => $id, 'nome' => $nome]);
