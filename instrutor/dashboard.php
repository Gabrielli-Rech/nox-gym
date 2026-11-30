<?php
require_once __DIR__ . '/inicio.php';

$alunosBase = 'FROM instrutor_alunos v JOIN usuarios u ON u.id = v.usuario_id
    WHERE v.instrutor_id = ? AND v.desvinculado_em IS NULL';
try {
    $resumo = consulta($pdo, "SELECT COUNT(*) AS alunos,
        COUNT(CASE WHEN u.status = 'ativo' THEN 1 END) AS ativos,
        COUNT(CASE WHEN u.status = 'inativo' THEN 1 END) AS inativos,
        COUNT(CASE WHEN u.status = 'bloqueado' THEN 1 END) AS bloqueados
        $alunosBase", [$instrutorId])->fetch();
} catch (PDOException $erro) {
    if (($erro->errorInfo[1] ?? null) !== 1146) {
        throw $erro;
    }
    error_log('NOX GYM: aplique a migração de vínculos do instrutor.');
    http_response_code(503);
    $titulo = 'Dashboard';
    require __DIR__ . '/../includes/painel.php';
    ?>
    <section class="dashboard-panel">
        <h1>Painel temporariamente indisponível</h1>
        <p role="alert">A atualização do banco de dados do painel está pendente. Avise a administração para aplicar a migração de vínculos.</p>
    </section>
    <?php
    require __DIR__ . '/../includes/painel_fim.php';
    exit;
}
$recentes = consulta($pdo, "SELECT u.id, u.nome, u.status, v.criado_em
    $alunosBase ORDER BY v.criado_em DESC, u.id DESC LIMIT 5", [$instrutorId])->fetchAll();

$treinosBase = "FROM treinos t JOIN usuarios u ON u.id = t.usuario_id
    JOIN instrutor_alunos v ON v.instrutor_id = t.instrutor_id AND v.usuario_id = t.usuario_id
    WHERE t.instrutor_id = ? AND v.desvinculado_em IS NULL AND t.status = 'ativo'";
$resumo['treinos'] = consulta($pdo, "SELECT COUNT(*) $treinosBase", [$instrutorId])->fetchColumn();
$treinos = consulta($pdo, "SELECT t.id, t.nome, u.nome AS aluno
    $treinosBase ORDER BY t.atualizado_em DESC, t.id DESC LIMIT 5", [$instrutorId])->fetchAll();

$indicadores = [
    ['alunos', 'Alunos vinculados', 'alunos.php', '♙', 'green'],
    ['ativos', 'Alunos ativos', 'alunos.php?status=ativo', '✓', 'cyan'],
    ['inativos', 'Alunos inativos', 'alunos.php?status=inativo', '−', 'orange'],
    ['treinos', 'Treinos ativos', 'treinos.php?status=ativo', '▤', 'purple'],
];
$titulo = 'Dashboard';
require __DIR__ . '/../includes/painel.php';
?>
<div class="instructor-dashboard">
    <section class="welcome-section">
        <div class="welcome-content">
            <span class="section-overline">PAINEL DO INSTRUTOR</span>
            <h1>Olá, <span><?= escapar($instrutor['nome']) ?></span>!</h1>
            <div class="instructor-hero-actions">
                <a class="form-submit-button" href="alunos.php?acao=criar">+ Novo aluno</a>
                <a class="form-cancel-button" href="alunos.php">Gerenciar alunos</a>
                <a class="form-cancel-button" href="treinos.php">Gerenciar treinos</a>
            </div>
        </div>
        <div class="welcome-decoration" aria-hidden="true">
            <div class="decoration-circle circle-one"></div>
            <div class="decoration-circle circle-two"></div>
            <span class="decoration-letter">N</span>
        </div>
    </section>

    <section class="stats-grid" aria-label="Indicadores">
        <?php foreach ($indicadores as [$chave, $rotulo, $destino, $icone, $cor]): ?>
            <a class="stat-card" href="<?= escapar($destino) ?>">
                <div class="stat-icon icon-<?= $cor ?>" aria-hidden="true"><?= escapar($icone) ?></div>
                <strong class="stat-number"><?= (int) $resumo[$chave] ?></strong>
                <span class="stat-description"><?= escapar($rotulo) ?></span>
                <span class="stat-bottom-line <?= $cor ?>-line" aria-hidden="true"></span>
            </a>
        <?php endforeach; ?>
    </section>
    <?php if ($resumo['bloqueados']): ?>
        <p class="instructor-dashboard-note"><a href="alunos.php?status=bloqueado"><?= (int) $resumo['bloqueados'] ?> aluno(s) com conta bloqueada →</a></p>
    <?php endif; ?>

    <div class="dashboard-grid">
        <section class="dashboard-panel">
            <div class="panel-heading">
                <h2>Alunos vinculados recentemente</h2>
                <a class="instructor-panel-link" href="alunos.php" aria-label="Ver todos os alunos">Ver todos →</a>
            </div>
            <?php if (!$recentes): ?>
                <div class="instructor-empty">
                    <strong>Nenhum aluno vinculado</strong>
                    <a class="form-submit-button" href="alunos.php?acao=criar">Cadastrar aluno</a>
                </div>
            <?php endif; ?>
            <?php foreach ($recentes as $aluno): ?>
                <a class="quick-action" href="aluno.php?id=<?= (int) $aluno['id'] ?>">
                    <span class="quick-icon green-bg" aria-hidden="true">♙</span>
                    <span class="quick-info">
                        <strong><?= escapar($aluno['nome']) ?></strong>
                        <small><?= escapar(ucfirst($aluno['status'])) ?> · <?= date('d/m/Y', strtotime($aluno['criado_em'])) ?></small>
                    </span>
                    <span class="quick-arrow" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </section>
        <section class="dashboard-panel">
            <div class="panel-heading">
                <h2>Treinos ativos</h2>
                <a class="instructor-panel-link" href="treinos.php?status=ativo" aria-label="Ver todos os treinos ativos">Ver todos →</a>
            </div>
            <?php if (!$treinos): ?><p class="instructor-empty">Nenhum treino ativo.</p><?php endif; ?>
            <?php foreach ($treinos as $treino): ?>
                <a class="quick-action" href="treino.php?id=<?= (int) $treino['id'] ?>">
                    <span class="quick-icon purple-bg" aria-hidden="true">▤</span>
                    <span class="quick-info"><strong><?= escapar($treino['nome']) ?></strong><small><?= escapar($treino['aluno']) ?></small></span>
                    <span class="quick-arrow" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../includes/painel_fim.php'; ?>
