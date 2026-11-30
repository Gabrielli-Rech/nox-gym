<?php
require_once __DIR__ . '/autenticacao.php';

$instrutor = instrutorAutenticado();
if ($instrutor === null) {
    redirecionar('login.php');
}
$instrutorId = (int) $instrutor['id'];

$areaInstrutor = true;
$prefixo = './';
$cssExtra = '../assets/css/instrutor-dashboard.css';
$cssExtraPagina = '../assets/css/alunos.css';

function alunoDoInstrutor(PDO $pdo, int $instrutorId, int $id): array
{
    return exigirRegistro(consulta($pdo, 'SELECT u.id, u.nome, u.email, u.telefone,
        u.data_nascimento, u.status, v.criado_em AS vinculado_em
        FROM instrutor_alunos v JOIN usuarios u ON u.id = v.usuario_id
        WHERE v.instrutor_id = ? AND v.usuario_id = ? AND v.desvinculado_em IS NULL',
        [$instrutorId, $id])->fetch());
}

function alunoCompartilhado(PDO $pdo, int $instrutorId, int $id): bool
{
    return (bool) consulta($pdo, 'SELECT 1 FROM instrutor_alunos
        WHERE usuario_id = ? AND instrutor_id <> ? AND desvinculado_em IS NULL LIMIT 1',
        [$id, $instrutorId])->fetchColumn();
}

function bloquearVinculo(PDO $pdo, int $instrutorId, int $id): void
{
    if (!consulta($pdo, 'SELECT usuario_id FROM instrutor_alunos
        WHERE instrutor_id = ? AND usuario_id = ? AND desvinculado_em IS NULL FOR UPDATE',
        [$instrutorId, $id])->fetchColumn()) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Registro indisponível.');
    }
}
