<?php
define('ROOT', __DIR__);

// Pasta das imagens dos produtos
define('UPLOADS_DIR', ROOT . '/uploads/produtos/');
define('UPLOADS_URL', '/uploads/produtos/');
define('THUMBS_DIR', UPLOADS_DIR . 'thumbs/');
define('THUMBS_URL', UPLOADS_URL . 'thumbs/');

// Ligação à base de dados: fica FORA do public_html (pasta config/ ao lado)
$conn_file = dirname(__DIR__) . '/config/conn.php';
if (!is_file($conn_file)) {
    // reserva, caso a pasta config/ tenha ficado dentro do public_html
    $conn_file = ROOT . '/config/conn.php';
}
require_once $conn_file;
