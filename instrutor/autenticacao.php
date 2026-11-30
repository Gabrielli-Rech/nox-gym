<?php
require_once __DIR__ . '/../includes/formularios.php';

sessaoNox();
tratarErrosBanco();
header('Cache-Control: no-store');

function instrutorAutenticado(): ?array
{
    global $pdo;
    if (!array_key_exists('instrutor_id', $_SESSION)) {
        return null;
    }

    $idSessao = $_SESSION['instrutor_id'];
    $id = is_int($idSessao) || is_string($idSessao)
        ? filter_var($idSessao, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;

    if ($id !== false && !isset($_SESSION['admin_id']) && !isset($_SESSION['usuario_id'])) {
        require_once __DIR__ . '/../config/conexao.php';
        $instrutor = consulta($pdo, "SELECT id, nome FROM instrutores WHERE id = ? AND status = 'ativo'", [$id])->fetch();
        if ($instrutor) {
            return $instrutor;
        }
    }

    unset($_SESSION['instrutor_id'], $_SESSION['instrutor_nome'], $_SESSION['instrutor_cpf']);
    session_regenerate_id(true);
    return null;
}
