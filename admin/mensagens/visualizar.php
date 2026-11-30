
<?php

require_once __DIR__ . '/../inicio.php';

$id = idConsulta();

$mensagem = exigirRegistro(
    consulta(
        $pdo,
        'SELECT * FROM mensagens_contato WHERE id = ?',
        [$id]
    )->fetch()
);

// Ao abrir uma mensagem nova, ela passa a ser considerada lida.
if ($mensagem['status'] === 'nova') {
    $pdo->beginTransaction();

    try {
        $atual = exigirRegistro(
            consulta(
                $pdo,
                'SELECT status FROM mensagens_contato WHERE id = ? FOR UPDATE',
                [$id]
            )->fetch()
        );

        if ($atual['status'] === 'nova') {
            gravarRegistro(
                $pdo,
                'mensagens_contato',
                ['status' => 'lida'],
                $id
            );

            logAdmin($pdo, 'mensagem_lida', $id);
        }

        $pdo->commit();

        $mensagem['status'] = 'lida';

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

// Busca o histórico de respostas e os administradores responsáveis.
$respostas = consulta(
    $pdo,
    "SELECT
        r.id,
        r.resposta,
        r.criado_em,
        a.nome AS administrador
    FROM respostas_mensagens r
    LEFT JOIN administradores a
        ON a.id = r.administrador_id
    WHERE r.mensagem_id = ?
    ORDER BY r.criado_em ASC, r.id ASC",
    [$id]
)->fetchAll();

$titulo = 'Mensagem recebida';
$menu = 'Mensagens';

require __DIR__ . '/../../includes/painel.php';
?>

<section class="admin-form-card mensagem-detalhe">

    <div class="mensagem-cabecalho">
        <div>
            <h2><?= escapar($mensagem['nome']) ?></h2>

            <p>
                <?= escapar($mensagem['email']) ?>
                ·
                <?= escapar($mensagem['telefone']) ?>
            </p>
        </div>

        <span class="mensagem-status status-<?= escapar($mensagem['status']) ?>">
            <?= escapar(ucfirst($mensagem['status'])) ?>
        </span>
    </div>

    <div class="mensagem-metadados">
        <span>
            <strong>Recebida em:</strong>
            <?= escapar($mensagem['criado_em']) ?>
        </span>
    </div>

    <div class="mensagem-conteudo">
        <h3>Mensagem original</h3>

        <p><?= nl2br(escapar($mensagem['mensagem'])) ?></p>
    </div>

    <section class="mensagem-historico" aria-labelledby="titulo-historico">

        <h3 id="titulo-historico">Histórico de respostas</h3>

        <?php if (empty($respostas)): ?>

            <p class="mensagem-vazia">
                Esta mensagem ainda não possui respostas.
            </p>

        <?php else: ?>

            <?php foreach ($respostas as $resposta): ?>

                <article class="mensagem-resposta">

                    <div class="resposta-cabecalho">
                        <strong>
                            <?= escapar($resposta['administrador'] ?? 'Administrador indisponível') ?>
                        </strong>

                        <time datetime="<?= escapar(date('c', strtotime($resposta['criado_em']))) ?>">
                            <?= escapar($resposta['criado_em']) ?>
                        </time>
                    </div>

                    <p><?= nl2br(escapar($resposta['resposta'])) ?></p>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <section class="mensagem-form-resposta" aria-labelledby="titulo-responder">

        <h3 id="titulo-responder">
            <?= empty($respostas) ? 'Responder mensagem' : 'Adicionar nova resposta' ?>
        </h3>

        <form
            action="responder.php?id=<?= (int) $mensagem['id'] ?>"
            method="POST"
        >

            <?php campoCsrf(); ?>

            <div class="form-field">

                <label for="resposta">Sua resposta</label>

                <textarea
                    id="resposta"
                    name="resposta"
                    rows="6"
                    maxlength="10000"
                    required
                    placeholder="Escreva sua resposta..."
                ></textarea>

                <small>
                    A resposta ficará registrada no histórico interno do Nox Gym.
                </small>

            </div>

            <div class="form-actions">

                <a class="form-cancel-button" href="index.php">
                    Voltar
                </a>

                <button type="submit" class="form-submit-button">
                    Salvar resposta
                </button>

            </div>

        </form>

    </section>

</section>

<?php require __DIR__ . '/../../includes/painel_fim.php'; ?>
