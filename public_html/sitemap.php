<?php
// Mapa do site para o Google (disponível em /sitemap.xml)
require_once __DIR__ . '/includes/funcoes.php';
header('Content-Type: application/xml; charset=utf-8');

$paginas = [
    ['/',                         'index.php',          '1.0'],
    ['/catalogo/artes-graficas',  'catalogo/secao.php', '0.8'],
    ['/catalogo/brindes',         'catalogo/secao.php', '0.8'],
    ['/contactos',                'contactos.php',      '0.6'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paginas as $p) {
    $data = date('Y-m-d', @filemtime(__DIR__ . '/' . $p[1]) ?: time());
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars(url_site($p[0])) . "</loc>\n";
    echo "    <lastmod>$data</lastmod>\n";
    echo "    <priority>{$p[2]}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
