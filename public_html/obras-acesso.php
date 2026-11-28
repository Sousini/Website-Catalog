<?php
/*
 * Acesso de administrador durante o "site em obras".
 *
 *   Entrar:  https://SEU-DOMINIO/obras-acesso.php?chave=TROCAR_ESTA_CHAVE
 *   Sair:    https://SEU-DOMINIO/obras-acesso.php?sair
 *
 * A chave tem de ser IGUAL à que está no .htaccess (linha tf_obras=...).
 * Se a mudares aqui, muda-a também lá.
 */

$CHAVE = 'TROCAR_ESTA_CHAVE';
$NOME_COOKIE = 'tf_obras';

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

if (isset($_GET['sair'])) {
    setcookie($NOME_COOKIE, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: /');
    exit;
}

if (isset($_GET['chave']) && hash_equals($CHAVE, (string) $_GET['chave'])) {
    setcookie($NOME_COOKIE, $CHAVE, [
        'expires'  => time() + 60 * 60 * 24 * 30, // 30 dias
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: /');
    exit;
}

// Chave errada ou em falta: mostra simplesmente a página de obras
http_response_code(503);
readfile(__DIR__ . '/manutencao.html');
