<?php
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$consulta = $pdo->prepare('SELECT * FROM atletas WHERE id = ?');
$consulta->execute([$id]);
$atleta = $consulta->fetch();
if (!$atleta) { http_response_code(404); exit('Atleta não encontrado.'); }
$titulo = 'Detalhes do Atleta';
include __DIR__ . '/includes/cabecalho.php';
?>
<h2>Detalhes do Atleta</h2>
<div class="detalhes">
    <p><strong>ID:</strong> <?= (int)$atleta['id'] ?></p>
    <p><strong>Nome:</strong> <?= h($atleta['nome']) ?></p>
    <p><strong>Idade:</strong> <?= h($atleta['idade']) ?> anos</p>
    <p><strong>Esporte:</strong> <?= h($atleta['esporte']) ?></p>
</div>
<div class="botoes">
    <a href="atleta_form.php?id=<?= (int)$atleta['id'] ?>" class="btn">Editar</a>
    <a href="atletas.php" class="btn">Voltar</a>
</div>
<?php include __DIR__ . '/includes/rodape.php'; ?>
