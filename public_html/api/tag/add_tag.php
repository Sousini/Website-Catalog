<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/api.php';

$nome = nome_valido($_POST['nome'] ?? '');
if (!$nome) json_erro('Escreve um nome para a tag (máx. 100 caracteres).');

$stmt = $conn->prepare("SELECT id FROM tags WHERE LOWER(nome) = LOWER(?) LIMIT 1");
$stmt->bind_param("s", $nome);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) json_erro('Já existe uma tag com esse nome.');
$stmt->close();

$stmt = $conn->prepare("INSERT INTO tags (nome) VALUES (?)");
$stmt->bind_param("s", $nome);
$stmt->execute();
json_ok(['id' => $stmt->insert_id, 'nome' => $nome]);
