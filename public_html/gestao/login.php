<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/sessao.php';
if (isset($_SESSION['admin_logged'])) {
    header("Location: /gestao/painel");
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Entrar - Painel Tipografia Freitas</title>

<link rel="stylesheet" href="<?= asset('/assets/css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('/assets/css/layout.css') ?>">
<link rel="stylesheet" href="<?= asset('/assets/css/login.css') ?>">
<link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>
<body>

<div class="login-container">
    <img class="login-logo" src="/assets/images/Logo.png" alt="Tipografia Freitas" width="170" height="76">
    <h1>Login Administração</h1>

    <?php if (isset($_GET['error'])): ?>
        <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form action="/api/auth/login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <label for="username">Utilizador:</label>
        <input type="text" name="username" id="username" autocomplete="username" required autofocus>

        <label for="password">Senha:</label>
        <div class="password-wrapper">
            <input type="password" name="password" id="password" autocomplete="current-password" required>
            <button type="button" id="togglePassword" aria-label="Mostrar senha">👁️</button>
        </div>

        <button type="submit">Entrar</button>
    </form>

    <a class="login-voltar" href="/">← Voltar ao site</a>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    togglePassword.textContent = isPassword ? '🙈' : '👁️';
});
</script>

</body>
</html>
