<?php
require_once __DIR__ . '/manutencao.php';
require_once __DIR__ . '/funcoes.php';

$title       = $title ?? 'Tipografia Freitas';
$description = $description ?? 'Tipografia Freitas, em Ronfe (Guimarães) desde 1979: design gráfico, impressão offset, digital e UV, corte e gravação a laser, acabamentos e brindes personalizados.';
$page_css    = $page_css ?? null;
$canonical   = $canonical ?? strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$og_image    = $og_image ?? '/assets/images/empresa.jpg';

$pagina_atual = '/' . trim(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'), '/');
function nav_ativo($prefixo, $pagina_atual)
{
    $ativo = $prefixo === '/' ? $pagina_atual === '/' || $pagina_atual === '/index.php'
                              : strpos($pagina_atual, $prefixo) === 0;
    return $ativo ? ' class="ativo" aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars(url_site($canonical)) ?>">
    <meta name="theme-color" content="#0e2225">

    <!-- Partilhas (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_PT">
    <meta property="og:site_name" content="Tipografia Freitas">
    <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars(url_site($canonical)) ?>">
    <meta property="og:image" content="<?= htmlspecialchars(url_site($og_image)) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preload" href="/assets/fonts/inter-regular.woff" as="font" type="font/woff" crossorigin>

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="<?= asset('/assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('/assets/css/layout.css') ?>">
    <link rel="stylesheet" href="<?= asset('/assets/css/animations.css') ?>">

    <!-- CSS ESPECÍFICO -->
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= asset('/assets/css/' . $page_css) ?>">
    <?php endif; ?>

    <link rel="icon" href="/assets/images/favicon.ico">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Tipografia Freitas",
        "image": "<?= htmlspecialchars(url_site('/assets/images/empresa.jpg')) ?>",
        "logo": "<?= htmlspecialchars(url_site('/assets/images/Logo.png')) ?>",
        "url": "<?= htmlspecialchars(url_site('/')) ?>",
        "telephone": "+351253532312",
        "email": "geral@tipografiafreitas.com",
        "foundingDate": "1979",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "R. Monte de Alvar 769",
            "postalCode": "4805-368",
            "addressLocality": "Ronfe",
            "addressCountry": "PT"
        },
        "openingHours": ["Mo-Fr 09:00-12:00", "Mo-Fr 14:00-17:00"],
        "sameAs": [
            "https://www.facebook.com/TipografiaFreitas",
            "https://www.instagram.com/tipografiafreitas/"
        ]
    }
    </script>
</head>

<body>

<a class="saltar-conteudo" href="#conteudo">Saltar para o conteúdo</a>

<header>
    <nav class="navbar" aria-label="Menu principal">

        <a href="/" class="header-logo">
            <img src="/assets/images/Logo.png" alt="Tipografia Freitas - início" width="170" height="76">
        </a>

        <ul class="nav-list" id="menu-principal">
            <li><a href="/"<?= nav_ativo('/', $pagina_atual) ?>>Início</a></li>
            <li><a href="/catalogo"<?= nav_ativo('/catalogo', $pagina_atual) ?>>Catálogo</a></li>
            <li><a href="/contactos"<?= nav_ativo('/contactos', $pagina_atual) ?>>Contactos</a></li>
        </ul>

        <button type="button" class="menu-toggle" id="mobile-menu" aria-label="Abrir menu" aria-controls="menu-principal" aria-expanded="false">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>

    </nav>
</header>

<div id="conteudo"></div>
