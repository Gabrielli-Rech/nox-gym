<?php

function modalidadesDisponiveis(PDO $pdo): array
{
    return consulta(
        $pdo,
        "SELECT id, nome, descricao, valor
        FROM modalidades
        WHERE status = 'ativo'
        ORDER BY nome"
    )->fetchAll();
}

function assinaturasExtrasAluno(PDO $pdo, int $alunoId): array
{
    return consulta(
        $pdo,
        "SELECT
            ae.id,
            ae.modalidade_id,
            ae.valor_contratado,
            ae.data_solicitacao,
            ae.data_aprovacao,
            ae.status,
            m.nome AS modalidade,
            m.descricao
        FROM assinaturas_extras ae
        JOIN modalidades m ON m.id = ae.modalidade_id
        WHERE ae.usuario_id = ?
        ORDER BY ae.data_solicitacao DESC, ae.id DESC",
        [$alunoId]
    )->fetchAll();
}
