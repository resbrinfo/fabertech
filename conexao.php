<?php
// Bloqueia o acesso direto ao arquivo via URL
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    header("HTTP/1.1 403 Forbidden");
    exit("Acesso negado.");
}

// Configurações do Servidor FaberTech
$host = 'localhost';
$db   = 'fabertechsrv_fabertech';
$user = 'fabertechsrv_faberte';
$pass = 'fabertech@@';

try {
    // Conexão segura usando PDO com charset moderno
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Retorna dados como array associativo
        PDO::ATTR_EMULATE_PREPARES => false, // Melhora a segurança contra SQL Injection
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
} catch (PDOException $e) {
    // Em produção, não mostramos detalhes técnicos para o usuário
    // Apenas registramos o erro internamente
    error_log("Erro de Conexão FaberTech: " . $e->getMessage());
    die("Desculpe, ocorreu um erro de conexão. Tente novamente mais tarde.");
}
?>