<?php
require_once __DIR__ . '/../../init.php';

header('Content-Type: application/json; charset=utf-8');

$sql = "
    SELECT 
        (SELECT COUNT(*) FROM produtos) AS produtos,


        (SELECT COUNT(*) 
         FROM produtos 
         WHERE secao = 'artes-graficas') AS artes,

        (SELECT COUNT(*) 
         FROM produtos 
         WHERE secao = 'brindes') AS brindes,
         
        (SELECT COUNT(*) FROM tags) AS tags,
        (SELECT COUNT(*) FROM subtags) AS subtags
";

$res = $conn->query($sql);
$data = $res->fetch_assoc();

echo json_encode([
    'produtos' => (int)$data['produtos'],
    'brindes' => (int)$data['brindes'],
    'artes' => (int)$data['artes'],
    'tags' => (int)$data['tags'],
    'subtags' => (int)$data['subtags']
], JSON_UNESCAPED_UNICODE);