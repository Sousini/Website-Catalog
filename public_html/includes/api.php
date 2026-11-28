<?php
// Respostas JSON das APIs do painel
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function json_ok($extra = [])
{
    echo json_encode(['success' => true] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

function json_erro($mensagem, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode(['success' => false, 'message' => $mensagem, 'error' => $mensagem], JSON_UNESCAPED_UNICODE);
    exit;
}

function nome_valido($nome)
{
    $nome = trim(preg_replace('/\s+/u', ' ', (string) $nome));
    if ($nome === '' || strlen($nome) > 100) return null;
    return $nome;
}
