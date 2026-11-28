<?php
// Regras para motores de busca (disponível em /robots.txt)
require_once __DIR__ . '/includes/funcoes.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Disallow: /api/\n";
echo "Disallow: /obras-acesso.php\n";
echo "\n";
echo "Sitemap: " . url_site('/sitemap.xml') . "\n";
