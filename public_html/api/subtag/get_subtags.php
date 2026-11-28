<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/api.php';

// Subtags com o número de produtos que as usam
$res = $conn->query("
    SELECT s.id, s.nome, s.tag_id, COUNT(ps.produto_id) AS produtos
    FROM subtags s
    LEFT JOIN produto_subtags ps ON ps.subtag_id = s.id
    GROUP BY s.id, s.nome, s.tag_id
    ORDER BY s.nome ASC
");

$subtags = [];
while ($row = $res->fetch_assoc()) {
    $subtags[] = [
        'id'       => (int) $row['id'],
        'nome'     => $row['nome'],
        'tag_id'   => (int) $row['tag_id'],
        'produtos' => (int) $row['produtos'],
    ];
}
echo json_encode($subtags, JSON_UNESCAPED_UNICODE);
