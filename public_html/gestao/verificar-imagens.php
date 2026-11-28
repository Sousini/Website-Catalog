<?php
require_once __DIR__ . '/../includes/funcoes.php';
// Relatório (só leitura): imagens sem produto e produtos sem imagem.
require_once __DIR__ . '/../init.php';
require_once ROOT . '/includes/auth.php';
require_once ROOT . '/includes/imagens.php';

$naBD = [];
$res = $conn->query("SELECT id, nome, imagem FROM produtos");
while ($r = $res->fetch_assoc()) {
    $naBD[$r['imagem']] = $r;
}

$ficheiros = array_values(array_filter(scandir(UPLOADS_DIR), function ($f) {
    return is_file(UPLOADS_DIR . $f) && $f[0] !== '.';
}));

$orfaos = array_values(array_diff($ficheiros, array_keys($naBD)));

// Apagar imagens sem produto (só as que estão mesmo na lista de órfãs)
$apagadas = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apagar'])) {
    foreach ((array) $_POST['apagar'] as $f) {
        $f = basename((string) $f);
        if (in_array($f, $orfaos, true)) {
            apagar_imagem_produto($f);
            $apagadas++;
        }
    }
    header('Location: /gestao/verificar-imagens?apagadas=' . $apagadas);
    exit;
}
$semImagem = array_filter($naBD, function ($p) { return !is_file(UPLOADS_DIR . $p['imagem']); });

function h($t) { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verificar imagens</title>
<link rel="stylesheet" href="<?= asset('/assets/css/base.css') ?>">
<style>
    main { max-width: 900px; margin: 40px auto; padding: 0 20px; }
    h1 { margin-bottom: 4px; } h2 { margin-top: 36px; }
    .ok { color: #78e0b0; } .aviso { color: #ffcc66; }
    ul { line-height: 1.8; } code { color: #5cc2b8; }
    .grelha { display: flex; flex-wrap: wrap; gap: 12px; }
    .grelha figure { margin: 0; width: 140px; font-size: 12px; word-break: break-all; }
    .grelha img { width: 140px; height: 100px; object-fit: cover; border-radius: 6px; }
    a { color: #5cc2b8; }
    .grelha label { cursor: pointer; display: block; }
    .grelha input { margin-bottom: 4px; }
    .botao-apagar { margin-top: 20px; padding: 12px 22px; border-radius: 25px; border: none; font-weight: 600;
        background: #c0392b; color: #fff; cursor: pointer; font-size: 15px; }
    .botao-apagar:hover { background: #e74c3c; }
</style>
</head>
<body>
<main>
    <h1>Verificar imagens</h1>
    <p><a href="/gestao/painel">← Voltar ao painel</a></p>
    <?php if (isset($_GET['apagadas'])): ?>
        <p class="ok"><?= (int) $_GET['apagadas'] ?> imagens apagadas.</p>
    <?php endif; ?>
    <p><?= count($naBD) ?> produtos na base de dados · <?= count($ficheiros) ?> imagens em <code>uploads/produtos/</code></p>

    <h2>Imagens sem produto (<?= count($orfaos) ?>)</h2>
    <?php if (!$orfaos): ?>
        <p class="ok">Nenhuma. Está tudo limpo.</p>
    <?php else: ?>
        <p class="aviso">Estas imagens não pertencem a nenhum produto (por exemplo, versões PNG antigas que já foram convertidas para JPG).
        Escolhe as que queres apagar. A miniatura de cada uma também é apagada.</p>
        <form method="post" onsubmit="return confirm('Apagar as imagens selecionadas? Esta ação não pode ser desfeita.');">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <p><label><input type="checkbox" id="todas" checked> Selecionar todas</label></p>
            <div class="grelha">
            <?php foreach ($orfaos as $f): ?>
                <figure>
                    <label>
                        <input type="checkbox" class="orfa" name="apagar[]" value="<?= h($f) ?>" checked>
                        <img src="<?= h(url_miniatura($f)) ?>" alt="" loading="lazy">
                        <figcaption><?= h($f) ?></figcaption>
                    </label>
                </figure>
            <?php endforeach; ?>
            </div>
            <p><button type="submit" class="botao-apagar">Apagar imagens selecionadas</button></p>
        </form>
        <script>
            document.getElementById('todas').addEventListener('change', function () {
                document.querySelectorAll('.orfa').forEach(c => { c.checked = this.checked; });
            });
        </script>
    <?php endif; ?>

    <h2>Produtos sem imagem (<?= count($semImagem) ?>)</h2>
    <?php if (!$semImagem): ?>
        <p class="ok">Nenhum. Todos os produtos têm imagem.</p>
    <?php else: ?>
        <p class="aviso">Estes produtos aparecem no catálogo sem imagem. Remove-os no painel e volta a adicioná-los.</p>
        <ul>
        <?php foreach ($semImagem as $p): ?>
            <li>#<?= (int) $p['id'] ?> — <?= h($p['nome']) ?> <small>(<?= h($p['imagem']) ?>)</small></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
