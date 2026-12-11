<?php
require_once __DIR__ . '/includes/funcoes.php';
$titulo = 'Cadastro de Usuário';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if ($nome === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (mb_strlen($nome) < 3 || strlen($senha) < 3) {
        $erro = 'O nome e a senha devem ter pelo menos 3 caracteres.';
    } else {
        $consulta = $pdo->prepare('SELECT id FROM usuarios WHERE nome = ?');
        $consulta->execute([$nome]);
        if ($consulta->fetch()) {
            $erro = 'Usuário já cadastrado.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $inserir = $pdo->prepare('INSERT INTO usuarios (nome, senha) VALUES (?, ?)');
            $inserir->execute([$nome, $hash]);
            header('Location: login.php?cadastro=ok');
            exit;
        }
    }
}
include __DIR__ . '/includes/cabecalho.php';
?>
<h2>Cadastro de Usuário</h2>
<form method="POST">
    <input type="text" name="nome" placeholder="Usuário" required minlength="3" value="<?= h($_POST['nome'] ?? '') ?>">
    <input type="password" name="senha" placeholder="Senha" required minlength="3">
    <button type="submit">Cadastrar</button>
</form>
<p style="text-align:center; margin-top:1rem">Já tem cadastro? <a href="login.php">Faça login</a></p>
<?php include __DIR__ . '/includes/rodape.php'; ?>
