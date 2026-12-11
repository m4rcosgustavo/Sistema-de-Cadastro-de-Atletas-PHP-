<?php
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: atletas.php');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $excluir = $pdo->prepare('DELETE FROM atletas WHERE id = ?');
    $excluir->execute([$id]);
}
header('Location: atletas.php');
exit;
