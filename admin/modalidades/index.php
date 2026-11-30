
<?php

require_once dirname(__DIR__) . '/inicio.php';

$menu = 'Modalidades';
$titulo = 'Solicitações de modalidades';

$erro = '';

/*
 * Aprovação e rejeição das solicitações.
 */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $id = filter_var(
        entrada($_POST, 'solicitacao_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $acao = entrada($_POST, 'acao');

    if (!$id || !in_array($acao, ['aprovar', 'rejeitar'], true)) {
        $erro = 'Solicitação ou ação inválida.';
    } else {
        try {
            $pdo->beginTransaction();

            $solicitacao = consulta(
                $pdo,
                "SELECT id, status
                 FROM assinaturas_extras
                 WHERE id = ?
                 FOR UPDATE",
                [$id]
            )->fetch();

            if (!$solicitacao) {
                throw new InvalidArgumentException(
                    'Solicitação não encontrada.'
                );
            }

            if ($solicitacao['status'] !== 'pendente') {
                throw new InvalidArgumentException(
                    'Esta solicitação já foi analisada.'
                );
            }

            if ($acao === 'aprovar') {
                consulta(
                    $pdo,
                    "UPDATE assinaturas_extras
                     SET status = 'aprovada',
                         aprovado_por = ?,
                         data_aprovacao = NOW()
                     WHERE id = ?",
                    [$_SESSION['admin_id'], $id]
                );

                logAdmin(
                    $pdo,
                    'modalidade_extra_aprovada',
                    (int) $id
                );

                $_SESSION['aviso_nox'] =
                    'Solicitação aprovada com sucesso.';

            } else {
                consulta(
                    $pdo,
                    "UPDATE assinaturas_extras
                     SET status = 'rejeitada'
                     WHERE id = ?",
                    [$id]
                );

                logAdmin(
                    $pdo,
                    'modalidade_extra_rejeitada',
                    (int) $id
                );

                $_SESSION['aviso_nox'] =
                    'Solicitação rejeitada com sucesso.';
            }

            $pdo->commit();

            header('Location: index.php');
            exit;

        } catch (InvalidArgumentException | PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erro = $e instanceof InvalidArgumentException
                ? $e->getMessage()
                : 'Não foi possível atualizar a solicitação.';
        }
    }
}

/*
 * Busca as solicitações.
 */

$registros = consulta(
    $pdo,
    "SELECT
        ae.id,
        u.nome AS aluno,
        u.email,
        m.nome AS modalidade,
        ae.valor_contratado,
        ae.data_solicitacao,
        ae.data_aprovacao,
        ae.status
     FROM assinaturas_extras ae
     JOIN usuarios u ON u.id = ae.usuario_id
     JOIN modalidades m ON m.id = ae.modalidade_id
     ORDER BY
        (ae.status = 'pendente') DESC,
        ae.data_solicitacao DESC,
        ae.id DESC"
)->fetchAll();

/*
 * Abre o painel administrativo.
 */

require_once dirname(__DIR__, 2) . '/includes/painel.php';

?>

<?php if ($erro !== ''): ?>
    <div class="management-empty" role="alert">
        <?= escapar($erro) ?>
    </div>
<?php endif; ?>

<div class="management-panel">

    <div class="management-panel-heading">
        <h2>Solicitações recebidas</h2>
        <span><?= count($registros) ?> registro(s)</span>
    </div>

    <div class="management-table-wrapper">

        <table class="management-table">

            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Modalidade</th>
                    <th>Valor mensal</th>
                    <th>Solicitação</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$registros): ?>

                    <tr>
                        <td colspan="6">
                            Nenhuma solicitação encontrada.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($registros as $registro): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= escapar($registro['aluno']) ?>
                                </strong>
                                <br>
                                <small>
                                    <?= escapar($registro['email']) ?>
                                </small>
                            </td>

                            <td>
                                <?= escapar($registro['modalidade']) ?>
                            </td>

                            <td>
                                R$ <?= number_format(
                                    (float) $registro['valor_contratado'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y',
                                    strtotime($registro['data_solicitacao'])
                                ) ?>
                            </td>

                            <td>
                                <span class="payment-status payment-status--<?= escapar($registro['status']) ?>">
                                    <?= escapar(ucfirst($registro['status'])) ?>
                                </span>
                            </td>

                            <td>

                                <?php if ($registro['status'] === 'pendente'): ?>

                                    <div class="management-actions">

                                        <form method="POST">
                                            <?php campoCsrf(); ?>

                                            <input
                                                type="hidden"
                                                name="solicitacao_id"
                                                value="<?= (int) $registro['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="acao"
                                                value="aprovar"
                                                class="form-save-button"
                                            >
                                                Aprovar
                                            </button>
                                        </form>

                                        <form method="POST">
                                            <?php campoCsrf(); ?>

                                            <input
                                                type="hidden"
                                                name="solicitacao_id"
                                                value="<?= (int) $registro['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="acao"
                                                value="rejeitar"
                                                class="form-cancel-button"
                                            >
                                                Rejeitar
                                            </button>
                                        </form>

                                    </div>

                                <?php else: ?>

                                    <span>Solicitação analisada</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require dirname(__DIR__, 2) . '/includes/painel_fim.php'; ?>
