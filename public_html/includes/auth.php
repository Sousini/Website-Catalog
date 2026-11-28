<?php
require_once __DIR__ . '/sessao.php';

$timeout = 7200; // 2 horas sem atividade

if(!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true){
    if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest'){
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>false,'error'=>'Não autorizado']);
        exit;
    } else {
        header("Location: /gestao/login");
        exit;
    }
}

if(isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout){
    session_unset();
    session_destroy();
    if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest'){
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>false,'error'=>'Sessão expirada']);
        exit;
    } else {
        header("Location: /gestao/login?error=Sessão expirada");
        exit;
    }
}

$_SESSION['LAST_ACTIVITY'] = time();

// Pedidos que alteram dados (POST) têm de trazer o token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_valido()) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Sessão inválida. Recarrega a página.', 'error' => 'Sessão inválida. Recarrega a página.'], JSON_UNESCAPED_UNICODE);
    exit;
}
