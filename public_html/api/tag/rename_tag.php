<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/api.php';

$id = (int) ($_POST['id'] ?? 0);
$nome = nome_valido($_POST['nome'] ?? '');
if ($id <= 0) json_erro('Tag inválida.');
if (!$nome) json_erro('Escreve um nome para a tag (máx. 100 caracteres).');

$stmt = $conn->prepare("SELECT id FROM tags WHERE LOWER(nome) = LOWER(?) AND id <> ? LIMIT 1");
$stmt->bind_param("si", $nome, $id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) json_erro('Já existe uma tag com esse nome.');
$stmt->close();

$stmt = $conn->prepare("UPDATE tags SET nome = ? WHERE id = ?");
$stmt->bind_param("si", $nome, $id);
$stmt->execute();
json_ok(['id' => $id, 'nome' => $nome]);
