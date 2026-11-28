<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/imagens.php';

while (ob_get_level()) ob_end_clean();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Accel-Expires: 0');

// ================= SECÇÃO =================
$secao = $_GET['secao'] ?? 'brindes';

// (opcional mas recomendado)
$validas = ['brindes', 'artes-graficas'];
if (!in_array($secao, $validas)) {
    $secao = 'brindes';
}

// ================= PRODUTOS =================
$stmt = $conn->prepare("
    SELECT id, nome, imagem
    FROM produtos
    WHERE secao = ?
    ORDER BY id DESC
");

$stmt->bind_param("s", $secao);
$stmt->execute();

// ❌ NÃO usar get_result()
// ✔ usar bind_result
$stmt->bind_result($id, $nome, $imagem);

$produtos = [];

while ($stmt->fetch()) {
    $produtos[$id] = [
        'id' => (int)$id,
        'nome' => $nome,
        'imagem' => url_imagem($imagem),
        'miniatura' => url_miniatura($imagem),
        'tags' => [],
        'subtags' => []
    ];
}

$stmt->close();

// ================= TAGS =================
$tagsRes = $conn->query("
    SELECT pt.produto_id, t.nome AS tag_nome
    FROM produto_tags pt
    JOIN tags t ON pt.tag_id = t.id
");

while ($row = $tagsRes->fetch_assoc()) {
    $pid = $row['produto_id'];

    if (!isset($produtos[$pid])) continue;

    $produtos[$pid]['tags'][] = $row['tag_nome'];
}

// ================= SUBTAGS =================
$subtagsRes = $conn->query("
    SELECT ps.produto_id, s.nome AS subtag_nome, t.nome AS tag_nome
    FROM produto_subtags ps
    JOIN subtags s ON ps.subtag_id = s.id
    JOIN tags t ON s.tag_id = t.id
");

while ($row = $subtagsRes->fetch_assoc()) {
    $pid = $row['produto_id'];

    if (!isset($produtos[$pid])) continue;

    $tagNome = $row['tag_nome'];
    $subtagNome = $row['subtag_nome'];

    if (!isset($produtos[$pid]['subtags'][$tagNome])) {
        $produtos[$pid]['subtags'][$tagNome] = [];
    }

    $produtos[$pid]['subtags'][$tagNome][] = $subtagNome;
}

// ================= OUTPUT =================
echo json_encode(array_values($produtos), JSON_UNESCAPED_UNICODE);
exit;