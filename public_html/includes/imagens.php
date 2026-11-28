<?php
/*
 * Processamento das imagens dos produtos.
 * - valida que é mesmo uma imagem (JPG, PNG ou WebP)
 * - corrige a rotação das fotos de telemóvel
 * - reduz para no máximo 2000 px e cria uma miniatura de 700 px
 */

const IMG_MAX_LADO    = 2000;
const THUMB_MAX_LADO  = 700;
const IMG_MAX_BYTES   = 20 * 1024 * 1024; // 20 MB
const JPG_QUALIDADE   = 82;

/**
 * Valida e grava a imagem enviada.
 * Devolve o nome do ficheiro gravado (ex.: prod_xxx.jpg).
 * Lança Exception com uma mensagem em português se algo falhar.
 */
function processar_imagem_upload(array $ficheiro): string
{
    if (($ficheiro['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $erros = [
            UPLOAD_ERR_INI_SIZE   => 'A imagem é demasiado grande para o servidor (máx. 20 MB).',
            UPLOAD_ERR_FORM_SIZE  => 'A imagem é demasiado grande (máx. 20 MB).',
            UPLOAD_ERR_PARTIAL    => 'O envio da imagem foi interrompido. Tenta de novo.',
            UPLOAD_ERR_NO_FILE    => 'Escolhe uma imagem.',
        ];
        throw new Exception($erros[$ficheiro['error'] ?? UPLOAD_ERR_NO_FILE] ?? 'Erro ao receber a imagem.');
    }

    if ($ficheiro['size'] > IMG_MAX_BYTES) {
        throw new Exception('A imagem é demasiado grande (máx. 20 MB).');
    }

    if (!is_uploaded_file($ficheiro['tmp_name'])) {
        throw new Exception('Ficheiro inválido.');
    }

    // Tipo REAL do ficheiro (não confia na extensão do nome)
    $info = @getimagesize($ficheiro['tmp_name']);
    $tipo = $info[2] ?? null;

    if (!in_array($tipo, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        $nomeOriginal = strtolower($ficheiro['name'] ?? '');
        if (preg_match('/\.hei[cf]$/', $nomeOriginal)) {
            throw new Exception('Fotos HEIC (iPhone) não são suportadas. No iPhone: Definições → Câmara → Formatos → "Mais compatível", ou envia a foto em JPG.');
        }
        throw new Exception('Formato não suportado. Usa JPG, PNG ou WebP.');
    }

    $largura = $info[0];
    $altura  = $info[1];
    if ($largura * $altura > 50_000_000) {
        throw new Exception('A imagem tem demasiados píxeis (máx. ~50 megapíxeis).');
    }

    // Abrir
    if ($tipo === IMAGETYPE_JPEG) {
        $img = @imagecreatefromjpeg($ficheiro['tmp_name']);
    } elseif ($tipo === IMAGETYPE_PNG) {
        $img = @imagecreatefrompng($ficheiro['tmp_name']);
    } else {
        $img = @imagecreatefromwebp($ficheiro['tmp_name']);
    }
    if (!$img) {
        throw new Exception('Não foi possível ler a imagem. O ficheiro pode estar danificado.');
    }

    // Corrigir rotação das fotos de telemóvel
    if ($tipo === IMAGETYPE_JPEG) {
        $img = corrigir_orientacao($img, $ficheiro['tmp_name']);
    }

    // PNG/WebP com transparência ficam em PNG; o resto passa a JPG
    $temTransparencia = ($tipo !== IMAGETYPE_JPEG) && imagem_tem_transparencia($img);
    $ext = $temTransparencia ? 'png' : 'jpg';

    $nome = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;

    if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);
    if (!is_dir(THUMBS_DIR))  mkdir(THUMBS_DIR, 0755, true);

    try {
        gravar_redimensionada($img, UPLOADS_DIR . $nome, IMG_MAX_LADO, $ext);
        gravar_redimensionada($img, THUMBS_DIR . $nome, THUMB_MAX_LADO, $ext);
    } catch (Exception $e) {
        apagar_imagem_produto($nome);
        throw new Exception('Erro ao gravar a imagem no servidor.');
    } finally {
        imagedestroy($img);
    }

    return $nome;
}

/** Apaga a imagem grande e a miniatura de um produto. */
function apagar_imagem_produto(?string $nome): void
{
    if (!$nome) return;
    $nome = basename($nome); // nunca sair da pasta
    if ($nome === '' || $nome === '.' || $nome === '..') return;

    $apagar = [UPLOADS_DIR . $nome, THUMBS_DIR . $nome];

    // PNG antiga com miniatura em JPG: só apaga essa miniatura se não houver
    // uma imagem JPG com o mesmo nome (a versão convertida, que a usa)
    $base = pathinfo($nome, PATHINFO_FILENAME);
    if (strtolower(pathinfo($nome, PATHINFO_EXTENSION)) !== 'jpg' && !is_file(UPLOADS_DIR . $base . '.jpg')) {
        $apagar[] = THUMBS_DIR . $base . '.jpg';
    }

    foreach ($apagar as $caminho) {
        if (is_file($caminho)) @unlink($caminho);
    }
}

/** URL da miniatura (ou da imagem grande, se a miniatura não existir). */
function url_miniatura(string $nome): string
{
    if (is_file(THUMBS_DIR . $nome)) {
        return THUMBS_URL . rawurlencode($nome);
    }
    // miniaturas JPG das imagens PNG antigas sem transparência
    $jpg = pathinfo($nome, PATHINFO_FILENAME) . '.jpg';
    if (is_file(THUMBS_DIR . $jpg)) {
        return THUMBS_URL . rawurlencode($jpg);
    }
    return UPLOADS_URL . rawurlencode($nome);
}

function url_imagem(string $nome): string
{
    return UPLOADS_URL . rawurlencode($nome);
}

/* ------------------------------------------------------------------ */

function gravar_redimensionada($img, string $destino, int $maxLado, string $ext): void
{
    $w = imagesx($img);
    $h = imagesy($img);
    $escala = min(1, $maxLado / max($w, $h));
    $nw = max(1, (int) round($w * $escala));
    $nh = max(1, (int) round($h * $escala));

    $saida = $img;
    if ($escala < 1) {
        $saida = imagecreatetruecolor($nw, $nh);
        if ($ext === 'png') {
            imagealphablending($saida, false);
            imagesavealpha($saida, true);
            imagefill($saida, 0, 0, imagecolorallocatealpha($saida, 0, 0, 0, 127));
        }
        imagecopyresampled($saida, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
    }

    if ($ext === 'png') {
        imagesavealpha($saida, true);
        $ok = imagepng($saida, $destino, 9);
    } else {
        // fundo branco caso a imagem original tivesse transparência residual
        if ($saida === $img && !imageistruecolor($saida)) {
            imagepalettetotruecolor($saida);
        }
        imageinterlace($saida, true); // JPG progressivo
        $ok = imagejpeg($saida, $destino, JPG_QUALIDADE);
    }

    if ($saida !== $img) imagedestroy($saida);
    if (!$ok) throw new Exception('Falha ao gravar ' . $destino);
    @chmod($destino, 0644);
}

function corrigir_orientacao($img, string $caminho)
{
    if (!function_exists('exif_read_data')) return $img;
    $exif = @exif_read_data($caminho);
    $o = $exif['Orientation'] ?? 1;

    $rodada = null;
    switch ((int) $o) {
        case 3: $rodada = imagerotate($img, 180, 0); break;
        case 6: $rodada = imagerotate($img, -90, 0); break;
        case 8: $rodada = imagerotate($img, 90, 0); break;
    }
    if ($rodada) {
        imagedestroy($img);
        return $rodada;
    }
    return $img;
}

function imagem_tem_transparencia($img): bool
{
    if (!imageistruecolor($img)) {
        return imagecolortransparent($img) >= 0;
    }
    $w = imagesx($img);
    $h = imagesy($img);
    // amostragem (rápido mesmo em imagens grandes)
    $passo = max(1, (int) floor(min($w, $h) / 200));
    for ($y = 0; $y < $h; $y += $passo) {
        for ($x = 0; $x < $w; $x += $passo) {
            if (((imagecolorat($img, $x, $y) >> 24) & 0x7F) > 0) return true;
        }
    }
    return false;
}
