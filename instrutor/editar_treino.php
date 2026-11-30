<?php
require_once __DIR__ . '/inicio.php';
require_once __DIR__ . '/../includes/treinos_dados.php';

$id = isset($_GET['id']) ? idConsulta() : null;
$campos = camposTreino();
$registro = $id === null ? ['data_inicio' => date('Y-m-d'), 'status' => 'rascunho'] : treinoVisivel($pdo, $id, $instrutorId);
if ($id !== null) {
    alunoDoInstrutor($pdo, $instrutorId, (int) $registro['usuario_id']);
}
$voltar = $id === null ? 'treinos.php' : 'treino.php?id=' . $id;
$titulo = $id === null ? 'Novo treino' : 'Editar treino';
$menu = 'Treinos';
$erro = '';
if ($id === null) {
    $alunos = consulta($pdo, "SELECT u.id, CONCAT(u.nome, ' — ', u.email)
        FROM instrutor_alunos v JOIN usuarios u ON u.id = v.usuario_id
        WHERE v.instrutor_id = ? AND v.desvinculado_em IS NULL AND u.status = 'ativo' ORDER BY u.nome, u.id",
        [$instrutorId])->fetchAll(PDO::FETCH_KEY_PAIR);
    if (isset($_GET['aluno'])) {
        $alunoId = idConsulta('aluno');
        if (!isset($alunos[$alunoId])) {
            http_response_code(404);
            exit('Aluno indisponível.');
        }
        $registro['usuario_id'] = $alunoId;
    }
    $campos = ['usuario_id' => ['Aluno', 'select', true, $alunos]] + $campos;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    try {
        $dados = validarDatasTreino(lerFormulario($campos));
        $pdo->beginTransaction();
        if ($id === null) {
            $alunoId = (int) $dados['usuario_id'];
            $ativo = consulta($pdo, "SELECT id FROM usuarios WHERE id = ? AND status = 'ativo' FOR UPDATE",
                [$alunoId])->fetchColumn();
            if (!$ativo) {
                throw new InvalidArgumentException('Selecione um aluno ativo vinculado à sua conta.');
            }
            if (!consulta($pdo, "SELECT id FROM instrutores WHERE id = ? AND status = 'ativo' FOR UPDATE",
                [$instrutorId])->fetchColumn()) {
                $pdo->rollBack();
                unset($_SESSION['instrutor_id']);
                redirecionar('login.php');
            }
            $dados['instrutor_id'] = $instrutorId;
        }
        bloquearVinculo($pdo, $instrutorId, (int) ($dados['usuario_id'] ?? $registro['usuario_id']));
        $idSalvo = gravarRegistro($pdo, 'treinos', $dados, $id);
        $pdo->commit();
        $_SESSION['aviso_nox'] = 'Treino salvo com sucesso.';
        redirecionar('treino.php?id=' . $idSalvo);
    } catch (InvalidArgumentException | PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erro = $e instanceof InvalidArgumentException ? $e->getMessage() : 'Não foi possível salvar o treino.';
        $registro = $_POST;
    }
}
require __DIR__ . '/../includes/painel.php';
?>
<h1 class="form-page-title"><?= escapar($titulo) ?></h1>
<?php if ($id === null && !$alunos): ?>
    <div class="dashboard-panel">
        <p>Vincule um aluno ativo antes de criar um treino.</p>
        <div class="form-actions"><a class="form-submit-button" href="alunos.php">Gerenciar alunos</a></div>
    </div>
<?php else:
    require __DIR__ . '/../includes/formulario_painel.php';
endif;
require __DIR__ . '/../includes/painel_fim.php';
