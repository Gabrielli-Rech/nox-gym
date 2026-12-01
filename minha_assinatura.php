
<?php

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/assinaturas_dados.php';

$usuario = exigirLogin();

$titulo = 'Minha assinatura';

$mensagemSolicitacao = '';
$erroSolicitacao = '';

// PROCESSAR SOLICITAÇÃO DE PAGAMENTO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $pagamentoId = filter_var(
        entrada($_POST, 'pagamento_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $formaPagamento = entrada($_POST, 'forma_pagamento');

    if ($pagamentoId === false) {
        $erroSolicitacao = 'Pagamento inválido.';
    } elseif (!in_array($formaPagamento, ['pix', 'cartao', 'dinheiro'], true)) {
        $erroSolicitacao = 'Selecione uma forma de pagamento válida.';
    } else {
        $atualizacao = $pdo->prepare("
            UPDATE pagamentos pg
            INNER JOIN assinaturas a
                ON a.id = pg.assinatura_id
            SET pg.forma_pagamento = ?
            WHERE pg.id = ?
                AND a.usuario_id = ?
                AND pg.status = 'pendente'
                AND (
                    pg.forma_pagamento IS NULL
                    OR pg.forma_pagamento = ''
                )
        ");

        $atualizacao->execute([
            $formaPagamento,
            $pagamentoId,
            (int) $usuario['id']
        ]);

        if ($atualizacao->rowCount() === 1) {
            $mensagemSolicitacao = 'Solicitação enviada! Aguarde a confirmação do administrador.';
        } else {
            $erroSolicitacao = 'Não foi possível solicitar este pagamento. Ele pode já ter sido solicitado ou não estar disponível.';
        }
    }
}

$assinaturas = assinaturasAluno($pdo, (int) $usuario['id']);

$assinaturaAtual = null;

foreach ($assinaturas as $assinatura) {
    if (in_array($assinatura['situacao'], ['ativa', 'agendada', 'pendente'], true)) {
        $assinaturaAtual = $assinatura;
        break;
    }
}

// PAGAMENTOS DO ALUNO
$consultaPagamentos = $pdo->prepare("
    SELECT
        pg.id,
        pg.valor,
        pg.data_vencimento,
        pg.data_pagamento,
        pg.forma_pagamento,
        pg.status,
        pg.observacao,
        pl.nome AS plano,
        CASE
            WHEN pg.status IN ('pendente', 'atrasado')
                 AND pg.data_vencimento < CURRENT_DATE
            THEN 'atrasado'
            ELSE pg.status
        END AS situacao
    FROM pagamentos pg
    INNER JOIN assinaturas a ON a.id = pg.assinatura_id
    INNER JOIN planos pl ON pl.id = a.plano_id
    WHERE a.usuario_id = ?
    ORDER BY pg.data_vencimento DESC, pg.id DESC
");

$consultaPagamentos->execute([(int) $usuario['id']]);

$pagamentos = $consultaPagamentos->fetchAll(PDO::FETCH_ASSOC);

// IDENTIFICAR O PRÓXIMO PAGAMENTO
$proximoPagamento = null;

foreach ($pagamentos as $pagamento) {
    if (in_array($pagamento['situacao'], ['pendente', 'atrasado'], true)) {
        $proximoPagamento = $pagamento;
        break;
    }
}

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

$rotulosAssinatura = [
    'ativa' => 'Assinatura ativa',
    'agendada' => 'Início agendado',
    'pendente' => 'Aguardando aprovação',
    'vencida' => 'Assinatura vencida',
    'cancelada' => 'Assinatura cancelada',
    'inativa' => 'Assinatura inativa'
];

require __DIR__ . '/includes/aluno_cabecalho.php';

?>

<section class="assinaturas-pagina">

    <div class="assinaturas-intro">
        <span class="assinaturas-etiqueta">MINHA CONTA</span>
        <h1>Minhas assinaturas</h1>
        <p>Acompanhe seu plano, seus benefícios e o período da sua assinatura.</p>
    </div>

    <?php if ($mensagemSolicitacao): ?>
        <div class="pagamento-sem-pendencia">
            <span>✓</span>
            <div>
                <strong>Solicitação enviada!</strong>
                <p><?= escapar($mensagemSolicitacao) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($erroSolicitacao): ?>
        <div class="pagamento-proximo pagamento-atrasado" role="alert">
            <strong><?= escapar($erroSolicitacao) ?></strong>
        </div>
    <?php endif; ?>

    <!-- ACESSO ÀS MODALIDADES EXTRAS -->
    <a href="modalidades.php" class="assinaturas-modalidades-card">

        <div class="assinaturas-modalidades-icone">
            <span>✦</span>
        </div>

        <div class="assinaturas-modalidades-conteudo">
            <span class="assinaturas-etiqueta">EXPANDA SUA EXPERIÊNCIA</span>

            <h2>Quer ir além do seu plano?</h2>

            <p>
                Explore modalidades extras como Boxe, Muay Thai, Pilates,
                Jiu-jitsu e muito mais. Encontre novas formas de evoluir.
            </p>

            <span class="assinaturas-modalidades-link">
                Explorar modalidades
                <span>→</span>
            </span>
        </div>

        <div class="assinaturas-modalidades-seta">
            →
        </div>

    </a>

    <?php if (!$assinaturas): ?>

        <div class="assinatura-vazia">
            <span class="assinatura-vazia-icone">✦</span>
            <h2>Você ainda não possui uma assinatura</h2>
            <p>Assim que uma assinatura for cadastrada para sua conta, os detalhes aparecerão aqui.</p>
        </div>

    <?php else: ?>

        <?php if ($assinaturaAtual): ?>

            <?php
            $situacao = $assinaturaAtual['situacao'];
            $rotulo = $rotulosAssinatura[$situacao] ?? ucfirst($situacao);
            ?>

            <article class="assinatura-destaque">

                <div class="assinatura-destaque-topo">
                    <div>
                        <span class="assinatura-etiqueta">SEU PLANO</span>
                        <h2><?= escapar($assinaturaAtual['nome']) ?></h2>
                    </div>

                    <span class="assinatura-status status-<?= escapar($situacao) ?>">
                        <?= escapar($rotulo) ?>
                    </span>
                </div>

                <p class="assinatura-descricao">
                    <?= nl2br(escapar($assinaturaAtual['descricao'] ?? '')) ?>
                </p>

                <div class="assinatura-informacoes">

                    <div class="assinatura-info">
                        <span>Valor contratado</span>
                        <strong>
                            R$ <?= number_format((float) $assinaturaAtual['valor_contratado'], 2, ',', '.') ?>
                        </strong>
                    </div>

                    <div class="assinatura-info">
                        <span>Data de início</span>
                        <strong>
                            <?= !empty($assinaturaAtual['data_inicio'])
                                ? date('d/m/Y', strtotime($assinaturaAtual['data_inicio']))
                                : '—' ?>
                        </strong>
                    </div>

                    <div class="assinatura-info">
                        <span>Vencimento do plano</span>
                        <strong>
                            <?= !empty($assinaturaAtual['data_fim'])
                                ? date('d/m/Y', strtotime($assinaturaAtual['data_fim']))
                                : '—' ?>
                        </strong>
                    </div>

                </div>

                <?php if (!empty($assinaturaAtual['beneficios'])): ?>

                    <div class="assinatura-beneficios">
                        <h3>Benefícios do plano</h3>
                        <p><?= nl2br(escapar($assinaturaAtual['beneficios'])) ?></p>
                    </div>

                <?php endif; ?>

            </article>

        <?php endif; ?>

        <!-- FINANCEIRO DO ALUNO -->
        <section class="pagamentos-aluno">

            <div class="pagamentos-aluno-titulo">
                <div>
                    <span class="assinaturas-etiqueta">FINANCEIRO</span>
                    <h2>Meus pagamentos</h2>
                    <p>Acompanhe seus vencimentos e o histórico financeiro.</p>
                </div>
            </div>

            <?php if ($proximoPagamento): ?>

                <article class="pagamento-proximo pagamento-<?= escapar($proximoPagamento['situacao']) ?>">

                    <div class="pagamento-proximo-info">

                        <span class="pagamento-legenda">
                            <?= $proximoPagamento['situacao'] === 'atrasado'
                                ? 'PAGAMENTO EM ATRASO'
                                : 'PRÓXIMO PAGAMENTO' ?>
                        </span>

                        <h3><?= escapar($proximoPagamento['plano']) ?></h3>

                        <strong>
                            R$ <?= number_format((float) $proximoPagamento['valor'], 2, ',', '.') ?>
                        </strong>

                        <p>
                            Vencimento:
                            <?= date('d/m/Y', strtotime($proximoPagamento['data_vencimento'])) ?>
                        </p>

                    </div>

                    <span class="pagamento-status status-<?= escapar($proximoPagamento['situacao']) ?>">
                        <?= escapar($rotulosStatus[$proximoPagamento['situacao']] ?? ucfirst($proximoPagamento['situacao'])) ?>
                    </span>

                </article>

            <?php else: ?>

                <div class="pagamento-sem-pendencia">
                    <span>✓</span>
                    <div>
                        <strong>Você está em dia!</strong>
                        <p>Não há pagamentos pendentes ou atrasados registrados.</p>
                    </div>
                </div>

            <?php endif; ?>

            <div class="pagamentos-historico">

                <div class="pagamentos-historico-titulo">
                    <h3>Histórico de pagamentos</h3>
                    <span><?= count($pagamentos) ?> registro(s)</span>
                </div>

                <?php if (!$pagamentos): ?>

                    <div class="pagamento-historico-vazio">
                        <span>◇</span>
                        <h3>Nenhum pagamento registrado</h3>
                        <p>Quando os pagamentos da sua assinatura forem gerados, eles aparecerão aqui.</p>
                    </div>

                <?php else: ?>

                    <div class="pagamentos-lista">

                        <?php foreach ($pagamentos as $pagamento): ?>

                            <article class="pagamento-historico-card">

                                <div class="pagamento-historico-principal">

                                    <div class="pagamento-historico-icone">
                                        <?= $pagamento['situacao'] === 'pago' ? '✓' : '◇' ?>
                                    </div>

                                    <div>
                                        <h4><?= escapar($pagamento['plano']) ?></h4>

                                        <p>
                                            Vencimento:
                                            <?= date('d/m/Y', strtotime($pagamento['data_vencimento'])) ?>
                                        </p>

                                        <?php if (!empty($pagamento['data_pagamento'])): ?>
                                            <p>
                                                Pago em:
                                                <?= date('d/m/Y H:i', strtotime($pagamento['data_pagamento'])) ?>
                                            </p>
                                        <?php endif; ?>

                                    </div>

                                </div>

                                <div class="pagamento-historico-detalhes">

                                    <strong>
                                        R$ <?= number_format((float) $pagamento['valor'], 2, ',', '.') ?>
                                    </strong>

                                    <span class="pagamento-status status-<?= escapar($pagamento['situacao']) ?>">
                                        <?= escapar($rotulosStatus[$pagamento['situacao']] ?? ucfirst($pagamento['situacao'])) ?>
                                    </span>

                                    <small>
                                        <?= escapar($rotulosForma[$pagamento['forma_pagamento'] ?? ''] ?? 'Forma não informada') ?>
                                    </small>

                                </div>

                                <?php if ($pagamento['status'] === 'pendente'): ?>

                                    <?php if (empty($pagamento['forma_pagamento'])): ?>

                                        <form method="post" class="pagamento-solicitacao-form">

                                            <?php campoCsrf(); ?>

                                            <input
                                                type="hidden"
                                                name="pagamento_id"
                                                value="<?= (int) $pagamento['id'] ?>"
                                            >

                                            <label for="forma-pagamento-<?= (int) $pagamento['id'] ?>">
                                                Escolha como deseja pagar:
                                            </label>

                                            <select
                                                id="forma-pagamento-<?= (int) $pagamento['id'] ?>"
                                                name="forma_pagamento"
                                                required
                                            >
                                                <option value="">Selecione</option>
                                                <option value="pix">Pix</option>
                                                <option value="cartao">Cartão</option>
                                                <option value="dinheiro">Dinheiro</option>
                                            </select>

                                            <button type="submit">
                                                Solicitar pagamento
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <div class="pagamento-sem-pendencia">
                                            <span>✓</span>
                                            <div>
                                                <strong>Aguardando confirmação</strong>
                                                <p>
                                                    Sua solicitação por
                                                    <?= escapar($rotulosForma[$pagamento['forma_pagamento']] ?? $pagamento['forma_pagamento']) ?>
                                                    foi enviada ao administrador.
                                                </p>
                                            </div>
                                        </div>

                                    <?php endif; ?>

                                <?php endif; ?>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </section>

        <?php
        $historico = array_filter($assinaturas, function ($assinatura) use ($assinaturaAtual) {
            return $assinaturaAtual === null || $assinatura !== $assinaturaAtual;
        });
        ?>

        <?php if ($historico): ?>

            <section class="assinaturas-historico">

                <div class="assinaturas-secao-titulo">
                    <h2>Histórico de assinaturas</h2>
                    <p>Consulte seus planos anteriores e outras assinaturas.</p>
                </div>

                <div class="assinaturas-lista">

                    <?php foreach ($historico as $assinatura): ?>

                        <article class="assinatura-historico-card">

                            <div>
                                <h3><?= escapar($assinatura['nome']) ?></h3>

                                <p>
                                    <?= escapar($assinatura['data_inicio']) ?>
                                    até
                                    <?= escapar($assinatura['data_fim']) ?>
                                </p>
                            </div>

                            <div class="assinatura-historico-detalhes">

                                <strong>
                                    R$ <?= number_format((float) $assinatura['valor_contratado'], 2, ',', '.') ?>
                                </strong>

                                <span class="assinatura-status status-<?= escapar($assinatura['situacao']) ?>">
                                    <?= escapar($rotulosAssinatura[$assinatura['situacao']] ?? ucfirst($assinatura['situacao'])) ?>
                                </span>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/includes/aluno_rodape.php'; ?>
