<?php
require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/modalidades_dados.php';

$usuario = exigirLogin();
$alunoId = (int) $usuario['id'];

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $modalidadeId = filter_var(
        entrada($_POST, 'modalidade_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($modalidadeId === false) {
        $erro = 'Modalidade inválida.';
    } else {
        $modalidade = consulta(
            $pdo,
            "SELECT id, valor FROM modalidades
            WHERE id = ? AND status = 'ativo'",
            [$modalidadeId]
        )->fetch();

        if (!$modalidade) {
            $erro = 'Essa modalidade não está disponível.';
        } else {
            $existente = consulta(
                $pdo,
                "SELECT id FROM assinaturas_extras
                WHERE usuario_id = ?
                AND modalidade_id = ?
                AND status IN ('pendente', 'aprovada')
                LIMIT 1",
                [$alunoId, $modalidadeId]
            )->fetch();

            if ($existente) {
                $erro = 'Você já possui uma solicitação pendente ou uma inscrição aprovada nessa modalidade.';
            } else {
                consulta(
                    $pdo,
                    "INSERT INTO assinaturas_extras
                    (usuario_id, modalidade_id, valor_contratado, status)
                    VALUES (?, ?, ?, 'pendente')",
                    [
                        $alunoId,
                        $modalidadeId,
                        $modalidade['valor']
                    ]
                );

                $mensagem = 'Solicitação enviada! Aguarde a aprovação da administração.';
            }
        }
    }
}

$modalidades = modalidadesDisponiveis($pdo);
$solicitacoes = assinaturasExtrasAluno($pdo, $alunoId);

$titulosStatus = [
    'pendente' => 'Aguardando aprovação',
    'aprovada' => 'Contratada',
    'rejeitada' => 'Rejeitada',
    'cancelada' => 'Cancelada'
];

$solicitacoesPorModalidade = [];

foreach ($solicitacoes as $solicitacao) {
    $solicitacoesPorModalidade[$solicitacao['modalidade_id']][] = $solicitacao;
}

$titulo = 'Modalidades extras';

require __DIR__ . '/includes/aluno_cabecalho.php';
?>

<section class="modalidades-pagina">

    <header class="modalidades-intro">
        <span class="modalidades-etiqueta">NOX GYM · EXPERIÊNCIA COMPLETA</span>
        <h1>Expanda seus treinos</h1>
        <p>
            Descubra novas modalidades, experimente outras atividades
            e leve sua evolução ainda mais longe.
        </p>
    </header>

    <?php if ($mensagem): ?>
        <div class="modalidade-alerta sucesso" role="status">
            <?= escapar($mensagem) ?>
        </div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="modalidade-alerta erro" role="alert">
            <?= escapar($erro) ?>
        </div>
    <?php endif; ?>

    <section class="modalidades-catalogo">

        <div class="modalidades-secao-titulo">
            <div>
                <span class="modalidades-etiqueta">ESCOLHA SUA EXPERIÊNCIA</span>
                <h2>Modalidades disponíveis</h2>
            </div>
            <span class="modalidades-total">
                <?= count($modalidades) ?> modalidades
            </span>
        </div>

        <?php if (!$modalidades): ?>

            <div class="modalidades-vazio">
                <h3>Nenhuma modalidade disponível</h3>
                <p>Novas atividades poderão ser adicionadas em breve.</p>
            </div>

        <?php else: ?>

            <div class="modalidades-grid">

                <?php foreach ($modalidades as $modalidade): ?>

                    <?php
                    $historico = $solicitacoesPorModalidade[$modalidade['id']] ?? [];
                    $solicitacaoAtiva = null;

                    foreach ($historico as $item) {
                        if (in_array($item['status'], ['pendente', 'aprovada'], true)) {
                            $solicitacaoAtiva = $item;
                            break;
                        }
                    }
                    ?>

                    <article class="modalidade-card">

                        <div class="modalidade-card-conteudo">
                            <span class="modalidade-card-categoria">MODALIDADE EXTRA</span>

                            <h3><?= escapar($modalidade['nome']) ?></h3>

                            <p>
                                <?= nl2br(escapar($modalidade['descricao'] ?? '')) ?>
                            </p>
                        </div>

                        <div class="modalidade-card-rodape">

                            <div class="modalidade-preco">
                                <strong>
                                    R$ <?= number_format((float) $modalidade['valor'], 2, ',', '.') ?>
                                </strong>
                                <span>valor adicional mensal</span>
                            </div>

                            <?php if ($solicitacaoAtiva): ?>

                                <span class="modalidade-status status-<?= escapar($solicitacaoAtiva['status']) ?>">
                                    <?= escapar($titulosStatus[$solicitacaoAtiva['status']]) ?>
                                </span>

                            <?php else: ?>

                                <form method="post" class="modalidade-formulario">
                                    <?php campoCsrf(); ?>

                                    <input
                                        type="hidden"
                                        name="modalidade_id"
                                        value="<?= (int) $modalidade['id'] ?>">

                                    <button type="submit" class="modalidade-botao">
                                        Solicitar inscrição
                                    </button>
                                </form>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

    <section class="modalidades-minhas">

        <div class="modalidades-secao-titulo">
            <div>
                <span class="modalidades-etiqueta">ACOMPANHAMENTO</span>
                <h2>Minhas solicitações</h2>
            </div>
        </div>

        <?php if (!$solicitacoes): ?>

            <div class="modalidades-vazio">
                <h3>Nenhuma solicitação realizada</h3>
                <p>Quando você solicitar uma modalidade, poderá acompanhar a situação aqui.</p>
            </div>

        <?php else: ?>

            <div class="modalidades-solicitacoes">

                <?php foreach ($solicitacoes as $solicitacao): ?>

                    <article class="modalidade-solicitacao">

                        <div>
                            <h3><?= escapar($solicitacao['modalidade']) ?></h3>

                            <p>
                                Solicitação:
                                <?= escapar(date('d/m/Y H:i', strtotime($solicitacao['data_solicitacao']))) ?>
                            </p>

                            <?php if ($solicitacao['data_aprovacao']): ?>
                                <p>
                                    Decisão:
                                    <?= escapar(date('d/m/Y H:i', strtotime($solicitacao['data_aprovacao']))) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="modalidade-solicitacao-detalhes">

                            <strong>
                                R$ <?= number_format((float) $solicitacao['valor_contratado'], 2, ',', '.') ?>
                            </strong>

                            <span class="modalidade-status status-<?= escapar($solicitacao['status']) ?>">
                                <?= escapar($titulosStatus[$solicitacao['status']] ?? ucfirst($solicitacao['status'])) ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</section>

<?php require __DIR__ . '/includes/aluno_rodape.php'; ?>