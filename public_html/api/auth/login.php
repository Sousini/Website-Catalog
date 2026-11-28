<?php
require_once __DIR__ . '/../../init.php';
require_once ROOT . '/includes/sessao.php';

function voltar($erro)
{
    header('Location: /gestao/login?error=' . urlencode($erro));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
    voltar('Sessão expirada, tenta de novo');
}

/* ---------- Limite de tentativas: 5 falhadas por IP → 15 minutos ---------- */
$MAX_TENTATIVAS = 5;
$BLOQUEIO = 15 * 60;
$ip = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
$ficheiroTentativas = sys_get_temp_dir() . '/tf_login_' . md5($ip . __DIR__);

$registo = ['n' => 0, 't' => 0];
if (is_file($ficheiroTentativas)) {
    $registo = json_decode((string) @file_get_contents($ficheiroTentativas), true) ?: $registo;
}
if ($registo['n'] >= $MAX_TENTATIVAS && (time() - $registo['t']) < $BLOQUEIO) {
    $min = ceil(($BLOQUEIO - (time() - $registo['t'])) / 60);
    voltar("Demasiadas tentativas. Tenta de novo daqui a $min min.");
}
if ((time() - $registo['t']) >= $BLOQUEIO) {
    $registo = ['n' => 0, 't' => 0];
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    voltar('Preencha todos os campos');
}

$stmt = $conn->prepare("SELECT id, username, password FROM usuarios WHERE username=? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $db_username, $db_password);
    $stmt->fetch();

    if (password_verify($password, $db_password)) {
        @unlink($ficheiroTentativas);
        session_regenerate_id(true);
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_id'] = $id;
        $_SESSION['LAST_ACTIVITY'] = time();
        header("Location: /gestao/painel");
        exit;
    }
}

// falhou: contar tentativa
$registo['n']++;
$registo['t'] = time();
@file_put_contents($ficheiroTentativas, json_encode($registo));

voltar('Utilizador ou senha incorretos');
