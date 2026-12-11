<?php
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$atleta = null;
if ($id) {
    $consulta = $pdo->prepare('SELECT * FROM atletas WHERE id = ?');
    $consulta->execute([$id]);
    $atleta = $consulta->fetch();
    if (!$atleta) { http_response_code(404); exit('Atleta não encontrado.'); }
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
    $esporte = trim($_POST['esporte'] ?? '');
    if ($nome === '' || !$idade || $idade < 1 || $esporte === '') {
        $erro = 'Preencha todos os campos corretamente.';
    } else {
        if ($id) {
            $sql = $pdo->prepare('UPDATE atletas SET nome = ?, idade = ?, esporte = ? WHERE id = ?');
            $sql->execute([$nome, $idade, $esporte, $id]);
        } else {
            $sql = $pdo->prepare('INSERT INTO atletas (nome, idade, esporte) VALUES (?, ?, ?)');
            $sql->execute([$nome, $idade, $esporte]);
        }
        header('Location: atletas.php');
        exit;
    }
    $atleta = ['nome'=>$nome, 'idade'=>$idade ?: '', 'esporte'=>$esporte];
}
$titulo = $id ? 'Editar Atleta' : 'Novo Atleta';
include __DIR__ . '/includes/cabecalho.php';
?>
<h2><?= $id ? 'Editar Atleta' : 'Novo Atleta' ?></h2>
<?php if ($erro): ?><div class="erro"><?= h($erro) ?></div><?php endif; ?>
<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= h($atleta['nome'] ?? '') ?>" required>
    <label>Idade:</label>
    <input type="number" name="idade" min="1" value="<?= h($atleta['idade'] ?? '') ?>" required>
    <label>Esporte:</label>
    <input type="text" name="esporte" value="<?= h($atleta['esporte'] ?? '') ?>" required>
    <button type="submit">Salvar</button>
    <a href="atletas.php" class="cancelar btn">Cancelar</a>
</form>
<?php include __DIR__ . '/includes/rodape.php'; ?>
