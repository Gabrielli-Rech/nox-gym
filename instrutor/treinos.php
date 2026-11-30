<?php
require_once __DIR__ . '/inicio.php';
$filtrarAtivos = entrada($_GET, 'status') === 'ativo';
$treinos = consulta($pdo, 'SELECT t.id, t.nome, t.status, u.nome AS aluno FROM treinos t
    JOIN usuarios u ON u.id = t.usuario_id
    JOIN instrutor_alunos v ON v.usuario_id = t.usuario_id AND v.instrutor_id = t.instrutor_id
    WHERE t.instrutor_id = ? AND v.desvinculado_em IS NULL'
    . ($filtrarAtivos ? " AND t.status = 'ativo'" : '') . ' ORDER BY t.id DESC', [$instrutorId])->fetchAll();
$titulo = 'Treinos';
require __DIR__ . '/../includes/painel.php';
?>
<h1 class="form-page-title"><?= $filtrarAtivos ? 'Treinos ativos' : 'Treinos' ?></h1>
<?php if ($filtrarAtivos): ?><a class="form-cancel-button" href="treinos.php">Ver todos os treinos</a><?php endif; ?>
<a class="instructor-create-button" href="editar_treino.php">+ Novo treino</a>
<div class="dashboard-panel quick-actions">
    <?php if (!$treinos): ?><p>Nenhum treino cadastrado.</p><?php endif; ?>
    <?php foreach ($treinos as $treino): ?>
        <a class="quick-action" href="treino.php?id=<?= (int) $treino['id'] ?>"><?= escapar($treino['nome']) ?> · <?= escapar($treino['aluno']) ?> · <?= escapar($treino['status']) ?></a>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/painel_fim.php'; ?>
