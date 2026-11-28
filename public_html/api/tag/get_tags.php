<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/api.php';

// Tags com o número de produtos que as usam
$res = $conn->query("
    SELECT t.id, t.nome, COUNT(pt.produto_id) AS produtos
    FROM tags t
    LEFT JOIN produto_tags pt ON pt.tag_id = t.id
    GROUP BY t.id, t.nome
    ORDER BY t.nome ASC
");

$tags = [];
while ($row = $res->fetch_assoc()) {
    $tags[] = ['id' => (int) $row['id'], 'nome' => $row['nome'], 'produtos' => (int) $row['produtos']];
}
echo json_encode($tags, JSON_UNESCAPED_UNICODE);
