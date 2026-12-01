
<?php
$estaEditando = isset($editar)
    ? (bool) $editar
    : (isset($id) && $id !== null);
?>

<section class="admin-form-card" aria-labelledby="admin-form-title">

    <header class="admin-form-header">
        <div>
            <span class="admin-form-eyebrow">
                <?= $estaEditando ? 'EDIÇÃO DE REGISTRO' : 'NOVO CADASTRO' ?>
            </span>

            <h1 id="admin-form-title">
                <?= escapar($titulo ?? 'Dados do cadastro') ?>
            </h1>

            <p>
                <?= $estaEditando
                    ? 'Confira e atualize as informações do registro.'
                    : 'Preencha os campos abaixo para cadastrar um novo registro.' ?>
            </p>
        </div>
    </header>

    <?php if (!empty($contexto)): ?>
        <div class="admin-form-context">
            <?= escapar($contexto) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($erro)): ?>
        <p class="form-error-message" role="alert" aria-live="assertive">
            <?= escapar($erro) ?>
        </p>
    <?php endif; ?>

    <form class="admin-create-form" method="post" enctype="multipart/form-data">

        <?php
        campoCsrf();
        exibirCampos($campos, $registro);
        ?>

        <div class="form-actions">

            <a class="form-cancel-button" href="<?= escapar($voltar ?? 'index.php') ?>">
                Voltar
            </a>

            <button class="form-submit-button" type="submit">
                <?= escapar($botao ?? 'Salvar') ?>
            </button>

        </div>

    </form>

</section>
