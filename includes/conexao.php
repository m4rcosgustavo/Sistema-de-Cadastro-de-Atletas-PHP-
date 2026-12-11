<?php
// Altere estes dados se a configuração do MySQL da sua máquina for diferente.
$host = 'localhost';
$banco = 'sistema_atletas';
$usuario = 'sistema_atletas';
$senha = 'senha123';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Erro ao conectar ao MySQL. Confira includes/conexao.php e se o serviço MySQL está ativo. Detalhe: ' . htmlspecialchars($e->getMessage()));
}
