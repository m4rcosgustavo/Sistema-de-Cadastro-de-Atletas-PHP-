<?php
require_once __DIR__ . '/includes/funcoes.php';
$titulo = 'Login';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $consulta = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE nome = ?');
    $consulta->execute([$nome]);
    $usuario = $consulta->fetch();
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        header('Location: atletas.php');
        exit;
    }
    $erro = 'Credenciais inválidas!';
}
include __DIR__ . '/includes/cabecalho.php';
?>
<h2>Login</h2>
<?php if ($erro): ?><div class="erro"><?= h($erro) ?></div><?php endif; ?>
<?php if (isset($_GET['cadastro'])): ?><div class="sucesso">Cadastro realizado! Faça seu login.</div><?php endif; ?>
<form method="POST">
    <input type="text" name="nome" placeholder="Usuário" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Entrar</button>
</form>
<p style="text-align:center; margin-top:1rem">Ainda não tem cadastro? <a href="cadastro.php">Cadastre-se</a></p>
<?php include __DIR__ . '/includes/rodape.php'; ?>
