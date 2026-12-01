<?php

require __DIR__ . '/menu_painel.php';

$area = $areaInstrutor ? 'Instrutor' : 'Administração';

$totalMensagensNovas = 0;

if (!$areaInstrutor) {
    try {
        $totalMensagensNovas = (int) consulta(
            $pdo,
            "SELECT COUNT(*) FROM mensagens_contato WHERE status = 'nova'"
        )->fetchColumn();
    } catch (PDOException $e) {
        error_log('NOX GYM: falha ao consultar notificações.');
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= escapar($titulo ?? 'Painel') ?> | Nox Gym</title>

    <?php if ($areaInstrutor): ?>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php endif; ?>

    <link rel="stylesheet" href="<?= $prefixo ?>../assets/css/admin/admin.css?v=3">

    <?php if (!empty($cssExtra)): ?>
        <link rel="stylesheet" href="<?= escapar($cssExtra) ?>">
    <?php endif; ?>

</head>

<body class="<?= $areaInstrutor ? 'instructor-area' : 'admin-area' ?>">

    <div class="admin-layout">


        <aside class="admin-sidebar">

            <a class="admin-brand" href="<?= escapar($prefixo . array_key_first($rotas)) ?>">

                <div class="brand-symbol" aria-hidden="true">N</div>

                <div class="brand-text">
                    <strong>NOX<span>GYM</span></strong>
                    <small><?= escapar($area) ?></small>
                </div>

            </a>

            <?php foreach ($gruposMenu as $nomeGrupo => $itensGrupo): ?>

                <div class="sidebar-section-label">
                    <?= escapar($nomeGrupo) ?>
                </div>

                <nav class="sidebar-nav" aria-label="<?= escapar($nomeGrupo) ?>">

                    <?php foreach ($itensGrupo as $rota => $dadosRota): ?>

                        <?php
                        $nomeRota = $dadosRota['nome'];
                        $iconeRota = $dadosRota['icone'];

                        if ($areaInstrutor) {
                            $rotaAtiva = $nomeRota === ($menu ?? $titulo);
                        } else {
                            $caminhoAtual = str_replace(
                                '\\',
                                '/',
                                $_SERVER['PHP_SELF']
                            );

                            $diretorioRota = dirname($rota);

                            $rotaAtiva = $rota === 'dashboard.php'
                                ? basename($caminhoAtual) === 'dashboard.php'
                                : str_contains(
                                    $caminhoAtual,
                                    '/' . $diretorioRota . '/'
                                );
                        }
                        ?>

                        <a
                            class="nav-item <?= $rotaAtiva ? 'active' : '' ?>"
                            href="<?= escapar($prefixo . $rota) ?>"
                            <?= $rotaAtiva ? 'aria-current="page"' : '' ?>>

                            <span class="nav-icon" aria-hidden="true">
                                <?= escapar($iconeRota) ?>
                            </span>

                            <span><?= escapar($nomeRota) ?></span>

                            <?php if (
                                !$areaInstrutor &&
                                $rota === 'mensagens/index.php' &&
                                $totalMensagensNovas > 0
                            ): ?>

                                <span
                                    class="nav-count"
                                    aria-label="<?= $totalMensagensNovas ?> mensagens novas">
                                    <?= $totalMensagensNovas > 99 ? '99+' : $totalMensagensNovas ?>
                                </span>

                            <?php endif; ?>

                        </a>

                    <?php endforeach; ?>

                </nav>

            <?php endforeach; ?>

            <div class="sidebar-bottom">

                <form method="post" action="<?= escapar($prefixo . 'logout.php') ?>">

                    <?php campoCsrf(); ?>

                    <button class="form-cancel-button" type="submit">
                        <span aria-hidden="true">↪</span>
                        Sair do painel
                    </button>

                </form>

            </div>

        </aside>


        <main class="admin-main">

            <header class="admin-topbar">

                <div class="topbar-left">

                    <span class="breadcrumb-muted">
                        <?= escapar($area) ?>
                    </span>

                    <span class="breadcrumb-separator">/</span>

                    <?php if ($areaInstrutor): ?>
                        <strong><?= escapar($titulo ?? '') ?></strong>
                    <?php else: ?>
                        <strong><?= escapar($menu ?? $titulo ?? '') ?></strong>
                    <?php endif; ?>

                </div>

                <span class="topbar-date">
                    <?= date('d/m/Y') ?>
                </span>

            </header>

            <div class="dashboard-content">

                <?php if (isset($_SESSION['aviso_nox'])): ?>

                    <p class="dashboard-panel" role="status" aria-live="polite">
                        <?= escapar($_SESSION['aviso_nox']) ?>
                    </p>

                    <?php unset($_SESSION['aviso_nox']); ?>

                <?php endif; ?>