
<?php

if (!isset($editar) || !$editar) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../inicio.php';

$tabela = 'pagamentos';
$menu = 'Pagamentos';
$titulo = 'Gerenciar pagamento';

$campos = [
    'status' => [
        'Situação',
        'select',
        true,
        opcoes(['pendente', 'pago', 'cancelado'])
    ],
    'forma_pagamento' => [
        'Forma de pagamento',
        'select',
        false,
        opcoes(['pix', 'cartao', 'dinheiro'])
    ],
    'observacao' => [
        'Observação',
        'text',
        false,
        255
    ]
];

$mostrarContexto = static function (array $registro) use ($pdo): string {
    $pagamento = consulta(
        $pdo,
        "SELECT
            u.nome AS aluno,
            pl.nome AS plano,
            pg.valor,
            pg.data_vencimento
         FROM pagamentos pg
         INNER JOIN assinaturas a ON a.id = pg.assinatura_id
         INNER JOIN usuarios u ON u.id = a.usuario_id
         INNER JOIN planos pl ON pl.id = a.plano_id
         WHERE pg.id = ?",
        [$registro['id']]
    )->fetch();

    if (!$pagamento) {
        return '';
    }

    return
        'Aluno: ' . $pagamento['aluno'] .
        ' · Plano: ' . $pagamento['plano'] .
        ' · Valor: R$ ' . number_format((float) $pagamento['valor'], 2, ',', '.') .
        ' · Vencimento: ' . date('d/m/Y', strtotime($pagamento['data_vencimento']));
};

$complementar = static function (
    array $dados,
    array $registro
): array {

    $statusAtual = $registro['status'];
    $novoStatus = $dados['status'] ?? '';

    if (!in_array($statusAtual, ['pendente', 'atrasado', 'pago', 'cancelado'], true)) {
        throw new InvalidArgumentException('Situação atual inválida.');
    }

    if (!in_array($novoStatus, ['pendente', 'pago', 'cancelado'], true)) {
        throw new InvalidArgumentException('Selecione uma situação válida.');
    }

    if ($statusAtual === 'pago' && $novoStatus !== 'pago') {
        throw new InvalidArgumentException(
            'Um pagamento confirmado não pode ser alterado por este formulário.'
        );
    }

    if ($statusAtual === 'cancelado' && $novoStatus !== 'cancelado') {
        throw new InvalidArgumentException(
            'Um pagamento cancelado não pode ser reativado por este formulário.'
        );
    }

    if ($novoStatus === 'pago') {
        if (empty($dados['forma_pagamento'])) {
            throw new InvalidArgumentException(
                'Informe a forma de pagamento para confirmar o recebimento.'
            );
        }

        $dados['data_pagamento'] = date('Y-m-d H:i:s');
        $dados['confirmado_por'] = $_SESSION['admin_id'];
    } else {
        $dados['data_pagamento'] = null;
        $dados['forma_pagamento'] = null;
        $dados['confirmado_por'] = null;
    }

    return $dados;
};

require __DIR__ . '/../formulario.php';
