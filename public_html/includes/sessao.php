<?php
// Sessão do painel de administração, com cookie protegido
if (session_status() === PHP_SESSION_NONE) {
    // a sessão dura até 2 horas sem atividade
    ini_set('session.gc_maxlifetime', '7200');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Token contra pedidos forjados (CSRF)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token()
{
    return $_SESSION['csrf_token'];
}

function csrf_valido()
{
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    return is_string($enviado) && $enviado !== '' && hash_equals($_SESSION['csrf_token'], $enviado);
}
