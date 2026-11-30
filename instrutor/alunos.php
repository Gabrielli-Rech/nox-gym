<?php
require_once __DIR__ . '/inicio.php';

$id = isset($_GET['id']) ? idConsulta() : null;
$acao = entrada($_GET, 'acao');
if (
    !in_array($acao, ['', 'criar', 'editar', 'desvincular'], true)
    || (in_array($acao, ['editar', 'desvincular'], true) !== ($id !== null))
) {
    http_response_code(404);
    exit('Operação indisponível.');
}

$campos = [
    'nome' => ['Nome', 'text', true, 120],
    'telefone' => ['Telefone', 'tel', false, 20],
    'data_nascimento' => ['Data de nascimento', 'date', false, 0],
];
if ($acao === 'criar') {
    $campos += [
        'email' => ['E-mail', 'email', true, 150],
        'senha' => ['Senha (8 a 72 bytes)', 'password', true, 72],
    ];
}
$registro = $id === null ? [] : alunoDoInstrutor($pdo, $instrutorId, $id);
$nomeAluno = $registro['nome'] ?? '';
$voltar = $id === null ? 'alunos.php' : 'aluno.php?id=' . $id;
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    if ($acao === '') {
        http_response_code(405);
        exit('Operação indisponível.');
    }

    try {
        if ($acao !== 'desvincular') {
            $dados = lerFormulario($campos);
            if ($dados['data_nascimento'] !== null && $dados['data_nascimento'] > date('Y-m-d')) {
                throw new InvalidArgumentException('A data de nascimento deve ser anterior ou igual a hoje.');
            }
        }

        $pdo->beginTransaction();
        if ($id !== null) {
            
            consulta($pdo, 'SELECT id FROM usuarios WHERE id = ? FOR UPDATE', [$id])->fetchColumn();
        }
        if (!consulta(
            $pdo,
            "SELECT id FROM instrutores WHERE id = ? AND status = 'ativo' FOR UPDATE",
            [$instrutorId]
        )->fetchColumn()) {
            $pdo->rollBack();
            unset($_SESSION['instrutor_id']);
            redirecionar('login.php');
        }

        if ($acao === 'criar') {
            $novoId = gravarRegistro($pdo, 'usuarios', $dados);
            gravarRegistro($pdo, 'instrutor_alunos', ['instrutor_id' => $instrutorId, 'usuario_id' => $novoId]);
            $mensagem = 'Aluno cadastrado e vinculado.';
            $voltar = 'aluno.php?id=' . $novoId;
        } else {
            bloquearVinculo($pdo, $instrutorId, $id);

            if ($acao === 'editar') {
                if (alunoCompartilhado($pdo, $instrutorId, $id)) {
                    throw new InvalidArgumentException('A edição de alunos compartilhados deve ser feita pela administração ou pelo próprio aluno.');
                }
                gravarRegistro($pdo, 'usuarios', $dados, $id);
                $mensagem = 'Dados do aluno atualizados.';
            } else {
                consulta($pdo, 'UPDATE instrutor_alunos SET desvinculado_em = CURRENT_TIMESTAMP
                    WHERE instrutor_id = ? AND usuario_id = ?', [$instrutorId, $id]);
                $mensagem = 'Vínculo removido. O cadastro do aluno foi preservado.';
                $voltar = 'alunos.php';
            }
        }
        $pdo->commit();
        $_SESSION['aviso_nox'] = $mensagem;
        redirecionar($voltar);
    } catch (InvalidArgumentException | PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erro = $e instanceof InvalidArgumentException ? $e->getMessage() : (($e->errorInfo[1] ?? null) === 1062
                ? 'Não foi possível cadastrar com este e-mail. A administração pode vincular contas existentes.'
                : 'Não foi possível concluir a operação.');
        $registro = array_intersect_key($_POST, $campos);
    }
}

$menu = 'Alunos';
$titulo = match ($acao) {
    'criar' => 'Novo aluno',
    'editar' => 'Editar aluno',
    'desvincular' => 'Desvincular aluno',
    default => 'Alunos',
};

if ($acao === '') {
    $statusOpcoes = opcoes(['ativo', 'inativo', 'bloqueado']);
    $status = entrada($_GET, 'status');
    $status = isset($statusOpcoes[$status]) ? $status : '';
    $busca = trim(entrada($_GET, 'busca'));
    $busca = mb_check_encoding($busca, 'UTF-8') ? mb_substr($busca, 0, 150) : '';
    $base = ' FROM instrutor_alunos v JOIN usuarios u ON u.id = v.usuario_id
        WHERE v.instrutor_id = ? AND v.desvinculado_em IS NULL';
    $params = [$instrutorId];
    if ($busca !== '') {
        $termo = '%' . strtr($busca, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $base .= " AND (u.nome LIKE ? ESCAPE '!' OR u.email LIKE ? ESCAPE '!' OR u.telefone LIKE ? ESCAPE '!')";
        array_push($params, $termo, $termo, $termo);
    }
    if ($status !== '') {
        $base .= ' AND u.status = ?';
        $params[] = $status;
    }
    $total = (int) consulta($pdo, 'SELECT COUNT(*)' . $base, $params)->fetchColumn();
    $porPagina = 15;
    $paginas = max(1, (int) ceil($total / $porPagina));
    $pagina = min($paginas, filter_var(
        entrada($_GET, 'pagina'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    ) ?: 1);
    $offset = ($pagina - 1) * $porPagina;
    $alunos = consulta($pdo, "SELECT u.id, u.nome, u.email, u.telefone, u.status,
        EXISTS (SELECT 1 FROM instrutor_alunos outro WHERE outro.usuario_id = u.id
            AND outro.instrutor_id <> v.instrutor_id AND outro.desvinculado_em IS NULL) AS compartilhado,
        (SELECT p.nome FROM assinaturas a JOIN planos p ON p.id = a.plano_id
            WHERE a.usuario_id = u.id AND a.status = 'ativa' AND CURRENT_DATE BETWEEN a.data_inicio AND a.data_fim
            ORDER BY a.data_inicio DESC, a.id DESC LIMIT 1) AS plano"
        . $base . " ORDER BY u.nome, u.id LIMIT $porPagina OFFSET $offset", $params)->fetchAll();
    $urlPagina = static fn(int $destino): string => 'alunos.php?' . http_build_query([
        'busca' => $busca,
        'status' => $status,
        'pagina' => $destino,
    ]);
}

require __DIR__ . '/../includes/painel.php';
$cssExtraPagina = '../assets/css/alunos.css';
?>
<h1 class="form-page-title"><?= escapar($titulo) ?></h1>
<?php if ($acao === 'criar' || $acao === 'editar'): ?>
    <?php
    $contexto = $acao === 'criar'
        ? 'Para vincular uma conta existente, solicite à administração a criação do primeiro treino.'
        : $nomeAluno;
    require __DIR__ . '/../includes/formulario_painel.php';
    ?>
<?php elseif ($acao === 'desvincular'): ?>
    <div class="admin-form-card">
        <p>Remover seu vínculo com <?= escapar($nomeAluno) ?>? A conta, as assinaturas e o histórico de treinos serão preservados.</p>
        <?php if ($erro): ?><p class="form-error-message" role="alert"><?= escapar($erro) ?></p><?php endif; ?>
        <form class="form-actions" method="post">
            <?php campoCsrf(); ?>
            <a class="form-cancel-button" href="<?= escapar($voltar) ?>">Voltar</a>
            <button class="form-submit-button" type="submit">Confirmar desvinculação</button>
        </form>
    </div>
<?php else: ?>
    <div class="instructors-heading">
        <a class="instructor-create-button" href="alunos.php?acao=criar">+ Novo aluno</a>
    </div>
    <div class="instructor-toolbar">
        <form method="get" class="instructor-filter-form" aria-label="Filtrar alunos">
            <div class="instructor-search">
                <input type="search" name="busca" aria-label="Nome, e-mail ou telefone" placeholder="Nome, e-mail ou telefone" maxlength="150" value="<?= escapar($busca) ?>">
            </div>
            <select name="status" aria-label="Situação da conta">
                <option value="">Todas as situações</option>
                <?php foreach ($statusOpcoes as $valor => $rotulo): ?>
                    <option value="<?= escapar($valor) ?>" <?= $status === $valor ? ' selected' : '' ?>><?= escapar($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="instructor-filter-button" type="submit">Filtrar</button>
            <a class="instructor-clear-button" href="alunos.php">Limpar</a>
        </form>
    </div>
    <section class="instructor-table-card">
        <div class="instructor-table-heading">
            <h2>Alunos vinculados</h2>
            <p><?= $total ?> resultado(s)</p>
        </div>
        <?php if (!$alunos): ?>
            <p class="instructor-empty">Nenhum aluno encontrado.</p>
        <?php else: ?>
            <div class="instructor-table-wrapper" tabindex="0" role="region" aria-label="Tabela de alunos">
                <table class="instructor-table">
                    <thead>
                        <tr>
                            <th scope="col">Aluno</th>
                            <th scope="col">Contato</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Plano vigente</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alunos as $aluno): ?>
                            <tr>
                                <th scope="row"><a class="form-cancel-button" href="aluno.php?id=<?= (int) $aluno['id'] ?>"><?= escapar($aluno['nome']) ?></a></th>
                                <td>
                                    <div class="instructor-contact"><span><?= escapar($aluno['email']) ?></span><small><?= escapar($aluno['telefone'] ?? '') ?></small></div>
                                </td>
                                <td><span class="instructor-status <?= $aluno['status'] === 'ativo' ? 'ativo' : 'inativo' ?>"><?= escapar($statusOpcoes[$aluno['status']]) ?></span></td>
                                <td><?= escapar($aluno['plano'] ?? 'Sem plano vigente') ?></td>
                                <td>
                                    <div class="instructor-row-actions">
                                        <a class="form-cancel-button" href="aluno.php?id=<?= (int) $aluno['id'] ?>">Ver</a>
                                        <?php if (!$aluno['compartilhado']): ?>
                                            <a class="form-cancel-button" href="alunos.php?acao=editar&amp;id=<?= (int) $aluno['id'] ?>">Editar</a>
                                        <?php endif; ?>
                                        <a class="form-cancel-button" href="alunos.php?acao=desvincular&amp;id=<?= (int) $aluno['id'] ?>">Desvincular</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <?php if ($paginas > 1): ?>
            <nav class="instructor-table-heading instructor-filter-form" aria-label="Paginação de alunos">
                <?php if ($pagina > 1): ?><a class="form-cancel-button" href="<?= escapar($urlPagina($pagina - 1)) ?>">Anterior</a><?php endif; ?>
                <span>Página <?= $pagina ?> de <?= $paginas ?></span>
                <?php if ($pagina < $paginas): ?><a class="form-cancel-button" href="<?= escapar($urlPagina($pagina + 1)) ?>">Próxima</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/painel_fim.php'; ?>