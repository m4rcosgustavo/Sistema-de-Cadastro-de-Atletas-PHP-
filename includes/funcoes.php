<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/conexao.php';

function esta_logado(): bool {
    return isset($_SESSION['usuario_id']);
}
function exigir_login(): void {
    if (!esta_logado()) {
        header('Location: login.php');
        exit;
    }
}
function h($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
