<?php
// Copiar este ficheiro para conn.php e preencher com os dados da base de dados.
// A pasta config/ fica FORA do public_html, para a senha não ser acessível pela internet.
// conn.php está no .gitignore: nunca é enviado para o repositório.

$host = 'localhost';
$db   = 'nome_da_base_de_dados';
$user = 'utilizador';
$pass = 'senha';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    error_log('Erro de ligação à base de dados: ' . $conn->connect_error);
    http_response_code(500);
    echo 'O site está temporariamente indisponível.';
    exit;
}

$conn->set_charset('utf8mb4');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
