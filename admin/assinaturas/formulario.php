
<?php
if (!isset($editar)) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../inicio.php';

$tabela = 'assinaturas';
$menu = 'Assinaturas';
$titulo = $editar ? 'Consultar e editar assinatura' : 'Nova assinatura';

$padroes = [
    'data_inicio' => date('Y-m-d'),
    'status' => 'pendente'
];

$campos = [
    'data_inicio' => ['Data de início', 'date', true, 0],
    'data_fim' => [
        $editar ? 'Data de término' : 'Data de término (opcional, use a duração do plano)',
        'date',
        $editar,
        0
    ],
    'valor_contratado' => [
        $editar ? 'Valor contratado (R$)' : 'Valor contratado (opcional, use o preço do plano)',
        'money',
        $editar,
        0
    ],
    'status' => [
        'Status',
        'select',
        true,
        opcoes(['pendente', 'ativa', 'expirada', 'cancelada'])
    ],
];

if ($editar) {
    $mostrarContexto = static function (array $registro) use ($pdo): string {
        $vinculo = consulta(
            $pdo,
            'SELECT u.nome AS aluno, p.nome AS plano
             FROM usuarios u
             JOIN planos p ON p.id = ?
             WHERE u.id = ?',
            [$registro['plano_id'], $registro['usuario_id']]
        )->fetch();

        return $vinculo
            ? $vinculo['aluno'] . ' · ' . $vinculo['plano']
            : '';
    };
} else {
    $campos = [
        'usuario_id' => [
            'Aluno',
            'select',
            true,
            consulta(
                $pdo,
                "SELECT id, CONCAT(nome, ' — ', email)
                 FROM usuarios
                 WHERE status = 'ativo'
                 ORDER BY nome"
            )->fetchAll(PDO::FETCH_KEY_PAIR)
        ],
        'plano_id' => [
            'Plano',
            'select',
            true,
            consulta(
                $pdo,
                "SELECT id, CONCAT(nome, ' — R$ ', valor)
                 FROM planos
                 WHERE status = 'ativo'
                 ORDER BY nome"
            )->fetchAll(PDO::FETCH_KEY_PAIR)
        ],
    ] + $campos;
}

$complementar = static function (
    array $dados,
    array $registro = []
) use ($pdo, $editar): array {

    if (!$editar) {
        $plano = consulta(
            $pdo,
            "SELECT valor, duracao_dias
             FROM planos
             WHERE id = ? AND status = 'ativo'
             FOR UPDATE",
            [$dados['plano_id']]
        )->fetch();

        $alunoAtivo = consulta(
            $pdo,
            "SELECT id
             FROM usuarios
             WHERE id = ? AND status = 'ativo'
             FOR UPDATE",
            [$dados['usuario_id']]
        )->fetchColumn();

        if (!$plano || !$alunoAtivo) {
            throw new InvalidArgumentException(
                'Selecione um aluno e um plano ativos.'
            );
        }

        $dados['valor_contratado'] ??= $plano['valor'];

        if ($dados['data_fim'] === null) {
            $inicio = new DateTimeImmutable($dados['data_inicio']);

            $dados['data_fim'] = $inicio
                ->modify('+' . max(0, (int) $plano['duracao_dias'] - 1) . ' days')
                ->format('Y-m-d');
        }

        $dados['criado_por_admin'] = $_SESSION['admin_id'];
    }

    if (
        empty($dados['data_fim'])
        || $dados['data_fim'] < $dados['data_inicio']
        || strlen($dados['data_fim']) !== 10
    ) {
        throw new InvalidArgumentException(
            'Confira a data de término da assinatura.'
        );
    }

    

    if (
        $editar
        && ($dados['status'] ?? '') === 'ativa'
    ) {
        $assinaturaId = (int) $registro['id'];

        if (
            ($registro['status'] ?? '') !== 'ativa'
            && empty($registro['data_aprovacao'])
        ) {
            consulta(
                $pdo,
                "UPDATE assinaturas
                SET data_aprovacao = NOW()
                WHERE id = ?",
                [$assinaturaId]
            );
        }

        // Busca a data de aprovação e a duração do plano.
        $dadosAssinatura = consulta(
            $pdo,
            "SELECT
                a.data_aprovacao,
                a.data_inicio,
                a.valor_contratado,
                p.duracao_dias
             FROM assinaturas a
             JOIN planos p ON p.id = a.plano_id
             WHERE a.id = ?
             FOR UPDATE",
            [$assinaturaId]
        )->fetch();

        if (!$dadosAssinatura) {
            throw new InvalidArgumentException(
                'Não foi possível localizar os dados da assinatura.'
            );
        }

        // Confere se já existem cobranças.
        $quantidadeExistente = (int) consulta(
            $pdo,
            "SELECT COUNT(*)
            FROM pagamentos
            WHERE assinatura_id = ?",
            [$assinaturaId]
        )->fetchColumn();

        if ($quantidadeExistente === 0) {

            $dataReferencia = $dadosAssinatura['data_aprovacao']
                ?: $dadosAssinatura['data_inicio'];

            $dataAprovacao = new DateTimeImmutable($dataReferencia);

            // Um pagamento para cada período mensal contratado.
            $quantidadeMensalidades = max(
                1,
                (int) round(
                    (int) $dadosAssinatura['duracao_dias'] / 30.4375
                )
            );

            $diaOriginal = (int) $dataAprovacao->format('d');

            // Preserva o valor histórico da assinatura.
            $valor = $dadosAssinatura['valor_contratado'];

            for ($mes = 0; $mes < $quantidadeMensalidades; $mes++) {

                $mesReferencia = $dataAprovacao
                    ->modify('first day of this month')
                    ->modify("+{$mes} months");

                $ultimoDia = (int) $mesReferencia->format('t');
                $diaVencimento = min($diaOriginal, $ultimoDia);

                $dataVencimento = $mesReferencia
                    ->setDate(
                        (int) $mesReferencia->format('Y'),
                        (int) $mesReferencia->format('m'),
                        $diaVencimento
                    )
                    ->format('Y-m-d');

                consulta(
                    $pdo,
                    "INSERT INTO pagamentos (
                        assinatura_id,
                        valor,
                        data_vencimento,
                        status
                    ) VALUES (?, ?, ?, 'pendente')",
                    [
                        $assinaturaId,
                        $valor,
                        $dataVencimento
                    ]
                );
            }
        }
    }

    return $dados;
};

require __DIR__ . '/../formulario.php';
