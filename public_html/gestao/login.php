<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/sessao.php';
if (isset($_SESSION['admin_logged'])) {
    header("Location: /gestao/painel");
    exit;
}
$erro = isset($_GET['error']) ? (string) $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0e2225">
    <title>Entrar · Painel Tipografia Freitas</title>

    <link rel="preload" href="/assets/fonts/inter-regular.woff" as="font" type="font/woff" crossorigin>
    <link rel="stylesheet" href="<?= asset('/assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('/assets/css/login.css') ?>">
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>
<body class="pagina-login">

<main class="login">

    <!-- Lado da marca -->
    <section class="login-marca" aria-hidden="true">
        <div class="login-marca-fundo"></div>
        <img class="login-marca-logo" src="/assets/images/Logo.png" alt="" width="200" height="89">
        <div class="login-marca-texto">
            <span class="login-kicker">Painel de gestão</span>
            <p class="login-marca-titulo">Design e impressão<br><span>desde 1979</span></p>
            <p class="login-marca-sub">Catálogo, produtos e tags da Tipografia Freitas, num só lugar.</p>
        </div>
        <span class="login-marca-rodape">tipografiafreitas.com</span>
    </section>

    <!-- Formulário -->
    <section class="login-form-lado">
        <div class="login-caixa">
            <img class="login-logo-movel" src="/assets/images/Logo.png" alt="Tipografia Freitas" width="150" height="67">

            <span class="login-kicker">Área reservada</span>
            <h1>Entrar</h1>
            <p class="login-intro">Introduz os teus dados para aceder ao painel.</p>

            <?php if ($erro !== ''): ?>
                <div class="login-erro" role="alert">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 7v6M12 16.5v.5"/></svg>
                    <span><?= htmlspecialchars($erro) ?></span>
                </div>
            <?php endif; ?>

            <form action="/api/auth/login.php" method="POST" id="formLogin" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

                <label class="campo" for="username">
                    <span class="campo-nome">Utilizador</span>
                    <span class="campo-caixa">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                        <input type="text" name="username" id="username" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
                    </span>
                </label>

                <label class="campo" for="password">
                    <span class="campo-nome">Senha</span>
                    <span class="campo-caixa">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" name="password" id="password" autocomplete="current-password" required>
                        <button type="button" class="ver-senha" id="verSenha" aria-label="Mostrar senha" aria-pressed="false">
                            <svg class="olho-aberto" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="olho-fechado" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6C3.8 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </span>
                    <span class="aviso-maiusculas" id="avisoMaiusculas" hidden>As maiúsculas estão ativas</span>
                </label>

                <button type="submit" class="login-botao" id="botaoEntrar">
                    <span>Entrar</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <div class="login-rodape">
                <a href="/">← Voltar ao site</a>
                <span class="login-seguro">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z"/></svg>
                    Ligação segura
                </span>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const senha = document.getElementById('password');
    const ver = document.getElementById('verSenha');
    const aviso = document.getElementById('avisoMaiusculas');
    const form = document.getElementById('formLogin');
    const botao = document.getElementById('botaoEntrar');

    ver.addEventListener('click', () => {
        const mostrar = senha.type === 'password';
        senha.type = mostrar ? 'text' : 'password';
        ver.classList.toggle('a-mostrar', mostrar);
        ver.setAttribute('aria-pressed', mostrar);
        ver.setAttribute('aria-label', mostrar ? 'Esconder senha' : 'Mostrar senha');
        senha.focus();
    });

    // aviso de maiúsculas ativas
    ['keydown', 'keyup'].forEach(ev => senha.addEventListener(ev, e => {
        if (e.getModifierState) aviso.hidden = !e.getModifierState('CapsLock');
    }));
    senha.addEventListener('blur', () => { aviso.hidden = true; });

    form.addEventListener('submit', e => {
        const u = document.getElementById('username');
        if (!u.value.trim()) { e.preventDefault(); u.focus(); u.closest('.campo').classList.add('falta'); return; }
        if (!senha.value) { e.preventDefault(); senha.focus(); senha.closest('.campo').classList.add('falta'); return; }
        botao.disabled = true;
        botao.classList.add('a-entrar');
        botao.querySelector('span').textContent = 'A entrar…';
    });

    document.querySelectorAll('.campo input').forEach(i => i.addEventListener('input', () => i.closest('.campo').classList.remove('falta')));
})();
</script>

</body>
</html>
