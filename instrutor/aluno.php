<?php
require_once __DIR__ . '/inicio.php';
require_once __DIR__ . '/../includes/assinaturas_dados.php';

$id = idConsulta();
$aluno = alunoDoInstrutor($pdo, $instrutorId, $id);
$treinos = consulta($pdo, 'SELECT id, nome, status FROM treinos WHERE usuario_id = ? AND instrutor_id = ?
    ORDER BY data_inicio DESC, id DESC', [$id, $instrutorId])->fetchAll();
$assinaturas = assinaturasAluno($pdo, $id);
$compartilhado = alunoCompartilhado($pdo, $instrutorId, $id);
$titulo = 'Detalhes do aluno';
$menu = 'Alunos';
require __DIR__ . '/../includes/painel.php';
?>
<section class="dashboard-panel instructor-panel">
    <h1><?= escapar($aluno['nome']) ?></h1>
    <dl class="quick-actions">
        <div>
            <dt>Situação da conta</dt>
            <dd><?= escapar(ucfirst($aluno['status'])) ?></dd>
        </div>
        <div>
            <dt>E-mail</dt>
            <dd><?= escapar($aluno['email']) ?></dd>
        </div>
        <div>
            <dt>Telefone</dt>
            <dd><?= escapar($aluno['telefone'] ?? 'Não informado') ?></dd>
        </div>
        <div>
            <dt>Data de nascimento</dt>
            <dd><?= $aluno['data_nascimento'] ? (new DateTimeImmutable($aluno['data_nascimento']))->format('d/m/Y') : 'Não informada' ?></dd>
        </div>
        <div>
            <dt>Vínculo desde</dt>
            <dd><?= (new DateTimeImmutable($aluno['vinculado_em']))->format('d/m/Y') ?></dd>
        </div>
    </dl>
    <div class="form-actions">
        <a class="form-cancel-button" href="alunos.php">Voltar aos alunos</a>

        <a class="form-cancel-button" href="alunos.php?acao=desvincular&amp;id=<?= $id ?>">
            Desvincular aluno
        </a>
    </div>
    <?php if ($compartilhado): ?><p>A edição de alunos compartilhados é feita pela administração ou pelo próprio aluno.</p><?php endif; ?>
</section>
<section class="dashboard-panel instructor-panel">
    <h2>Planos e histórico de assinaturas</h2>
    <?php if (!$assinaturas): ?><p>Nenhuma assinatura cadastrada.</p><?php endif; ?>
    <div class="quick-actions">
        <?php foreach ($assinaturas as $assinatura): ?>
            <article>
                <h3><?= escapar($assinatura['nome']) ?></h3>
                <p><?= escapar(ucfirst($assinatura['situacao'])) ?> · <?= (new DateTimeImmutable($assinatura['data_inicio']))->format('d/m/Y') ?> a <?= (new DateTimeImmutable($assinatura['data_fim']))->format('d/m/Y') ?></p>
                <?php if ($assinatura['descricao']): ?><p><?= nl2br(escapar($assinatura['descricao'])) ?></p><?php endif; ?>
                <?php if ($assinatura['beneficios']): ?><p><?= nl2br(escapar($assinatura['beneficios'])) ?></p><?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="dashboard-panel instructor-panel">
    <h2>Treinos do aluno com você</h2>
    <div class="quick-actions">
        <?php if (!$treinos): ?><p>Nenhum treino cadastrado.</p><?php endif; ?>
        <?php foreach ($treinos as $treino): ?>
            <a class="quick-action" href="treino.php?id=<?= (int) $treino['id'] ?>"><?= escapar($treino['nome']) ?> · <?= escapar(ucfirst($treino['status'])) ?></a>
        <?php endforeach; ?>
    </div>
    <?php if ($aluno['status'] === 'ativo'): ?>
        <div class="form-actions"><a class="form-submit-button" href="editar_treino.php?aluno=<?= $id ?>">Novo treino</a></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/painel_fim.php'; ?>