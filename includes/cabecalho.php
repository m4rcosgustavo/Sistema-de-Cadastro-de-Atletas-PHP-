<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($titulo ?? 'Sistema de Cadastro de Atletas') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <img src="assets/logo.png" alt="Logo" class="logo">
    <h1>Sistema de Cadastro de Atletas</h1>
</header>
<nav>
    <a href="index.php">Início</a>
    <?php if (esta_logado()): ?>
        <a href="atletas.php">Atletas</a>
        <a href="atleta_form.php">Novo Atleta</a>
        <a href="logout.php">Sair (<?= h($_SESSION['usuario_nome']) ?>)</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="cadastro.php">Cadastro</a>
    <?php endif; ?>
</nav>
<main>
<?php if (!empty($erro)): ?><div class="erro"><?= h($erro) ?></div><?php endif; ?>
<?php if (!empty($sucesso)): ?><div class="sucesso"><?= h($sucesso) ?></div><?php endif; ?>
