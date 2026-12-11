<?php
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();
$titulo = 'Atletas Cadastrados';
$busca = trim($_GET['busca'] ?? '');
if ($busca !== '') {
    $consulta = $pdo->prepare('SELECT * FROM atletas WHERE nome LIKE ? ORDER BY nome');
    $consulta->execute(['%' . $busca . '%']);
} else {
    $consulta = $pdo->query('SELECT * FROM atletas ORDER BY nome');
}
$atletas = $consulta->fetchAll();
include __DIR__ . '/includes/cabecalho.php';
?>
<h2>Atletas Cadastrados</h2>
<form method="GET" action="atletas.php" class="filtro">
    <input type="text" name="busca" placeholder="Filtrar por nome" value="<?= h($busca) ?>">
    <button type="submit">Filtrar</button>
    <?php if ($busca !== ''): ?><a href="atletas.php" class="btn limpar">Limpar</a><?php endif; ?>
</form>
<?php if ($atletas): ?>
<ul class="lista-atletas">
<?php foreach ($atletas as $atleta): ?>
<li>
    <div class="atleta-info"><strong><?= h($atleta['nome']) ?></strong> - <?= h($atleta['esporte']) ?> (<?= h($atleta['idade']) ?> anos)</div>
    <div class="atleta-acoes">
        <a href="atleta_detalhe.php?id=<?= (int)$atleta['id'] ?>" class="ver">Ver</a>
        <a href="atleta_form.php?id=<?= (int)$atleta['id'] ?>" class="editar">Editar</a>
        <form method="POST" action="atleta_excluir.php" style="display:inline; padding:0; margin:0; box-shadow:none; border:0; width:auto" onsubmit="return confirm('Tem certeza que deseja remover este atleta?')">
            <input type="hidden" name="id" value="<?= (int)$atleta['id'] ?>">
            <button type="submit" class="remover-btn" style="margin:0">Remover</button>
        </form>
    </div>
</li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<div class="sem-atletas"><p>Nenhum atleta cadastrado.</p><a href="atleta_form.php" class="btn">Adicionar primeiro atleta</a></div>
<?php endif; ?>
<?php include __DIR__ . '/includes/rodape.php'; ?>
