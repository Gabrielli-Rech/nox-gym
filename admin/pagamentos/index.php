
<?php

require_once __DIR__ . '/../inicio.php';

$titulo = 'Pagamentos';
$tabela = 'pagamentos';

$sqlLista = "
    SELECT
        pg.id,
        u.nome AS aluno,
        pl.nome AS plano,
        pg.valor,
        pg.data_vencimento,
        pg.data_pagamento,
        pg.forma_pagamento,

        CASE
            WHEN pg.status IN ('pendente', 'atrasado')
                 AND pg.data_vencimento < CURRENT_DATE
            THEN 'atrasado'
            ELSE pg.status
        END AS situacao

    FROM pagamentos pg

    INNER JOIN assinaturas a ON a.id = pg.assinatura_id
    INNER JOIN usuarios u ON u.id = a.usuario_id
    INNER JOIN planos pl ON pl.id = a.plano_id

    ORDER BY
        CASE
            WHEN pg.status = 'pendente' THEN 0
            WHEN pg.status = 'atrasado' THEN 1
            WHEN pg.status = 'pago' THEN 2
            ELSE 3
        END,
        pg.data_vencimento ASC
";

$registros = consulta($pdo, $sqlLista)->fetchAll();

$rotulosStatus = [
    'pendente' => 'Pendente',
    'pago' => 'Pago',
    'atrasado' => 'Atrasado',
    'cancelado' => 'Cancelado'
];

$rotulosForma = [
    'pix' => 'Pix',
    'cartao' => 'Cartão',
    'dinheiro' => 'Dinheiro'
];

require __DIR__ . '/../../includes/painel.php';

?>

<div class="management-header">
    <div>
        <span class="section-overline">FINANCEIRO / NOX GYM</span>
        <h1>Pagamentos</h1>
        <p>Gerencie os recebimentos e acompanhe a situação financeira dos alunos.</p>
    </div>
</div>

<div class="management-panel">

    <div class="management-panel-heading">
        <div>
            <span class="section-overline">CONTROLE FINANCEIRO</span>
            <h2>Histórico de pagamentos</h2>
            <p>Consulte e gerencie os pagamentos das assinaturas.</p>
        </div>

        <span class="management-total">
            <?= count($registros) ?> registro(s)
        </span>
    </div>

    <div class="management-table-wrapper">

        <table class="management-table">

            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Plano</th>
                    <th>Valor</th>
                    <th>Vencimento</th>
                    <th>Pagamento</th>
                    <th>Forma</th>
                    <th>Situação</th>
                    <th class="actions-column">Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($registros)): ?>

                    <tr>
                        <td colspan="8" class="management-empty">
                            <div class="empty-icon">◇</div>
                            <strong>Nenhum pagamento encontrado</strong>
                            <span>Os pagamentos registrados aparecerão aqui.</span>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($registros as $registro): ?>

                        <?php
                        $situacao = $registro['situacao'];
                        $rotulo = $rotulosStatus[$situacao] ?? ucfirst($situacao);
                        ?>

                        <tr>

                            <td>
                                <?= escapar($registro['aluno']) ?>
                            </td>

                            <td>
                                <?= escapar($registro['plano']) ?>
                            </td>

                            <td>
                                R$ <?= number_format(
                                    (float) $registro['valor'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td class="admin-date">
                                <?= date(
                                    'd/m/Y',
                                    strtotime($registro['data_vencimento'])
                                ) ?>
                            </td>

                            <td class="admin-date">
                                <?= !empty($registro['data_pagamento'])
                                    ? date(
                                        'd/m/Y H:i',
                                        strtotime($registro['data_pagamento'])
                                    )
                                    : '—' ?>
                            </td>

                            <td>
                                <?= escapar(
                                    $rotulosForma[$registro['forma_pagamento'] ?? '']
                                    ?? '—'
                                ) ?>
                            </td>

                            <td>
                                <span class="payment-status payment-status--<?= escapar($situacao) ?>">
                                    <?= escapar($rotulo) ?>
                                </span>
                            </td>

                            <td class="actions-column">
                                <a
                                    class="form-cancel-button"
                                    href="editar.php?id=<?= (int) $registro['id'] ?>"
                                >
                                    Gerenciar
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <div class="management-table-footer">
        <span>NOX GYM · CONTROLE FINANCEIRO</span>
        <span><span class="footer-dot">●</span> Dados atualizados</span>
    </div>

</div>

<?php require __DIR__ . '/../../includes/painel_fim.php'; ?>
