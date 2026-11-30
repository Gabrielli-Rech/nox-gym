
<?php
require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/treinos_dados.php';

$usuario = exigirLogin();

$id = isset($_GET['id']) ? idConsulta() : null;

if ($id !== null) {
    $treino = treinoVisivel($pdo, $id, null, (int) $usuario['id']);
    $exercicios = exerciciosTreino($pdo, $id);
} else {
    $treinos = consulta(
        $pdo,
        "SELECT t.id, t.nome, t.objetivo, t.status,
                i.nome AS instrutor
         FROM treinos t
         JOIN instrutores i ON i.id = t.instrutor_id
         WHERE t.usuario_id = ?
           AND t.status <> 'rascunho'
         ORDER BY (t.status = 'ativo') DESC,
                  t.data_inicio DESC",
        [$usuario['id']]
    )->fetchAll();
}

$titulo = 'Meus treinos';

require __DIR__ . '/includes/aluno_cabecalho.php';
?>

<section class="treinos-pagina">

    <header class="treinos-intro">
        <div>
            <span class="tag">SUA EVOLUÇÃO</span>
            <h1>Meus treinos</h1>
            <p>
                Confira seus treinos personalizados e acompanhe
                sua jornada na Nox Gym.
            </p>
        </div>

        <?php if ($id !== null): ?>
            <a href="meus_treinos.php" class="treino-voltar">
                ← Todos os treinos
            </a>
        <?php else: ?>
            <div class="treinos-contador">
                <span><?= count($treinos) ?></span>
                <small><?= count($treinos) === 1 ? 'treino disponível' : 'treinos disponíveis' ?></small>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($id !== null): ?>

        <section class="treino-detalhes-card">
            <?php require __DIR__ . '/includes/treino_detalhes.php'; ?>
        </section>

    <?php else: ?>

        <?php if (!$treinos): ?>

            <div class="treinos-vazio">
                <div class="treinos-vazio-icone" aria-hidden="true">✦</div>
                <h2>Nenhum treino disponível</h2>
                <p>
                    Assim que seu instrutor publicar um treino personalizado,
                    ele aparecerá aqui.
                </p>
            </div>

        <?php else: ?>

            <section class="treinos-lista" aria-label="Lista de treinos">

                <?php foreach ($treinos as $treino): ?>

                    <?php
                    $statusTreino = camposTreino()['status'][3][$treino['status']]
                        ?? $treino['status'];

                    $treinoAtivo = $treino['status'] === 'ativo';
                    ?>

                    <a
                        class="treino-card <?= $treinoAtivo ? 'treino-ativo' : '' ?>"
                        href="meus_treinos.php?id=<?= (int) $treino['id'] ?>"
                    >

                        <div class="treino-card-topo">
                            <span class="treino-card-icone" aria-hidden="true">
                                ✦
                            </span>

                            <span class="treino-status <?= $treinoAtivo ? 'status-ativo' : 'status-outro' ?>">
                                <?= escapar($statusTreino) ?>
                            </span>
                        </div>

                        <div class="treino-card-conteudo">
                            <h2><?= escapar($treino['nome']) ?></h2>

                            <p class="treino-objetivo">
                                <?= escapar($treino['objetivo'] ?: 'Treino personalizado para você.') ?>
                            </p>
                        </div>

                        <div class="treino-card-rodape">
                            <span>
                                <span aria-hidden="true">♙</span>
                                <?= escapar($treino['instrutor']) ?>
                            </span>

                            <span class="treino-card-link">
                                Ver treino →
                            </span>
                        </div>

                    </a>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/includes/aluno_rodape.php'; ?>
