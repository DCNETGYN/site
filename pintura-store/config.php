<?php
// Configurações do site
define('SITE_NAME', 'Tintas Profissionais');
define('SITE_URL', 'http://localhost/pintura-store');
define('SITE_EMAIL', 'contato@tintasprofissionais.com.br');
define('SITE_PHONE', '(11) 99999-8888');

// Conexão com o banco de dados (se precisar)
$host = 'localhost';
$dbname = 'tintasprofissionais';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// Funções utilitárias
function formatPrice($price) {
    return 'R$ ' . number_format($price, 2, ',', '.');
}

function cleanInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>