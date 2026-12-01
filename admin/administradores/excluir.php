
<?php

require_once __DIR__ . '/../inicio.php';

$id = idConsulta();

$administrador = exigirRegistro(
    consulta(
        $pdo,
        'SELECT nome, email, status FROM administradores WHERE id = ?',
        [$id]
    )->fetch()
);

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    if ($id === (int) $_SESSION['admin_id']) {

        $erro = 'Você não pode desativar a conta com a qual está conectado.';

    } else {

        $pdo->beginTransaction();

        $ativos = consulta(
            $pdo,
            "SELECT id FROM administradores
             WHERE status = 'ativo'
             ORDER BY id
             FOR UPDATE"
        )->fetchAll(PDO::FETCH_COLUMN);

        if (in_array($id, $ativos, true) && count($ativos) === 1) {

            $pdo->rollBack();

            $erro = 'Mantenha pelo menos um administrador ativo.';

        } else {

            gravarRegistro(
                $pdo,
                'administradores',
                ['status' => 'inativo'],
                $id
            );

            logAdmin($pdo, 'administrador_desativado', $id);

            $pdo->commit();

            $_SESSION['aviso_nox'] = 'Administrador desativado.';

            redirecionar('index.php');
        }
    }
}

$titulo = 'Desativar administrador';
$prefixo = '../';

require __DIR__ . '/../../includes/painel.php';

?>

<section class="delete-page">

    <a href="index.php" class="management-back-button">
        ← Voltar para administradores
    </a>

    <div class="delete-card">

        <div class="delete-icon" aria-hidden="true">!</div>

        <span class="delete-eyebrow">
            AÇÃO ADMINISTRATIVA
        </span>

        <h1>Confirmar desativação</h1>

        <p class="delete-description">
            Você está prestes a desativar o acesso deste administrador.
        </p>

        <div class="delete-user">

            <strong>
                <?= escapar($administrador['nome']) ?>
            </strong>

            <span>
                <?= escapar($administrador['email']) ?>
            </span>

            <span>
                Status atual:
                <?= escapar(ucfirst($administrador['status'])) ?>
            </span>

        </div>

        <div class="delete-warning">
            <strong>Atenção:</strong>

            A conta perderá acesso ao painel. Seus vínculos e registros de
            auditoria serão preservados.
        </div>

        <?php if ($erro !== ''): ?>

            <div class="delete-error" role="alert" aria-live="assertive">
                <?= escapar($erro) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="?id=<?= (int) $id ?>">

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
