<?php
/*
 * Segunda proteção do modo "site em obras".
 * Mesmo que o .htaccess ou uma cache do servidor falhe, as páginas públicas
 * mostram a página de obras enquanto existir o ficheiro manutencao.on.
 * A chave tem de ser igual à do .htaccess e do obras-acesso.php.
 */
$tf_raiz = dirname(__DIR__);
if (is_file($tf_raiz . '/manutencao.on') && (($_COOKIE['tf_obras'] ?? '') !== 'TROCAR_ESTA_CHAVE')) {
    http_response_code(503);
    header('Retry-After: 3600');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('Content-Type: text/html; charset=utf-8');
    readfile($tf_raiz . '/manutencao.html');
    exit;
}

// Páginas públicas: o navegador e o servidor confirmam sempre a versão mais recente
header('Cache-Control: no-cache');
