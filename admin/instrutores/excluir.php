
<?php

require_once __DIR__ . '/../inicio.php';

$id = idConsulta();

$registro = exigirRegistro(
    consulta(
        $pdo,
        'SELECT nome FROM instrutores WHERE id = ?',
        [$id]
    )->fetch()
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verificarCsrf();

    $pdo->beginTransaction();

    try {

        gravarRegistro(
            $pdo,
            'instrutores',
            ['status' => 'inativo'],
            $id
        );

        logAdmin($pdo, 'instrutor_desativado', $id);

        $pdo->commit();

        $_SESSION['aviso_nox'] = 'Instrutor desativado.';

        redirecionar('index.php');

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

$titulo = 'Desativar instrutor';
$menu = 'Instrutores';
$prefixo = '../';

require __DIR__ . '/../../includes/painel.php';

?>

<section class="delete-page">

    <a href="index.php" class="management-back-button">
        ← Voltar para instrutores
    </a>

    <div class="delete-card">

        <div class="delete-icon" aria-hidden="true">!</div>

        <span class="delete-eyebrow">
            AÇÃO ADMINISTRATIVA
        </span>

        <h1>Confirmar desativação</h1>

        <p class="delete-description">
            Você está prestes a desativar o acesso deste instrutor.
        </p>

        <div class="delete-user">

            <strong>
                <?= escapar($registro['nome']) ?>
            </strong>

            <span>
                Instrutor
            </span>

        </div>

        <div class="delete-warning">
            <strong>Atenção:</strong>

            O instrutor perderá acesso ao painel. Os registros e vínculos
            existentes serão preservados.
        </div>

        <form method="post">

            <?php campoCsrf(); ?>

            <div class="delete-actions">

                <a href="index.php" class="delete-cancel">
                    Cancelar
                </a>

                <button type="submit" class="delete-button">
                    Confirmar desativação
                </button>

            </div>

        </form>

    </div>

</section>

<?php require __DIR__ . '/../../includes/painel_fim.php'; ?>
