
<?php
require_once __DIR__ . '/includes/autenticacao.php';

$usuario = exigirLogin();

$campos = [
    'nome' => ['Nome completo', 'text', true, 120],
    'email' => ['E-mail', 'email', true, 150],
    'telefone' => ['Telefone', 'tel', false, 20],
    'data_nascimento' => ['Data de nascimento', 'date', false, 0],
    'foto' => ['Foto de perfil', 'imagem', false, 255],
];

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $novasImagens = [];

    try {

        $camposTexto = array_diff_key($campos, ['foto' => true]);

        $dados = lerFormulario($camposTexto);

        if (
            $dados['data_nascimento'] !== null &&
            $dados['data_nascimento'] > date('Y-m-d')
        ) {
            throw new InvalidArgumentException(
                'A data de nascimento não pode ser futura.'
            );
        }

        $dados['foto'] = $usuario['foto'] ?? null;

        $dados = receberImagens($campos, $dados, $novasImagens);

        consulta(
            $pdo,
            "UPDATE usuarios
            SET nome = ?, email = ?, telefone = ?, data_nascimento = ?, foto = ?
            WHERE id = ? AND status = 'ativo'",
            [...array_values($dados), $usuario['id']]
        );

        $_SESSION['usuario_nome'] = $dados['nome'];
        $_SESSION['usuario_email'] = $dados['email'];
        $_SESSION['perfil_salvo'] = true;

        redirecionar('editar_perfil.php');

    } catch (InvalidArgumentException | PDOException $e) {
        limparImagensNaoSalvas($novasImagens);

        $erro = $e instanceof InvalidArgumentException
            ? $e->getMessage()
            : (
                ($e->errorInfo[1] ?? null) === 1062
                    ? 'Este e-mail já está cadastrado.'
                    : 'Não foi possível atualizar seu perfil.'
            );

        $usuario = array_merge($usuario, $_POST);
    }
}

$titulo = 'Editar perfil';

require __DIR__ . '/includes/aluno_cabecalho.php';

$fotoValida = caminhoImagem((string) ($usuario['foto'] ?? ''));
?>

<section class="editar-perfil">

    <div class="editar-perfil-intro">
        <div>
            <span class="tag">MINHA CONTA</span>
            <h1>Editar perfil</h1>
            <p>
                Mantenha suas informações atualizadas para aproveitar
                melhor sua experiência na Nox Gym.
            </p>
        </div>

        <a href="perfil.php" class="voltar-perfil">
            ← Voltar ao meu perfil
        </a>
    </div>

    <?php if ($erro): ?>
        <div class="mensagem-perfil erro" role="alert">
            <span aria-hidden="true">!</span>
            <?= escapar($erro) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['perfil_salvo'])): ?>
        <div class="mensagem-perfil sucesso" role="status">
            <span aria-hidden="true">✓</span>
            Perfil atualizado com sucesso!
        </div>

        <?php unset($_SESSION['perfil_salvo']); ?>
    <?php endif; ?>

    <form
        method="post"
        enctype="multipart/form-data"
        class="editar-perfil-form"
    >

        <?php campoCsrf(); ?>

        <section class="editor-card">

            <div class="editor-card-titulo">
                <div>
                    <span class="editor-etapa">01</span>
                    <h2>Foto de perfil</h2>
                </div>

                <p>Personalize sua identificação</p>
            </div>

            <div class="foto-editor">

                <div class="foto-preview">
                    <?php if ($fotoValida): ?>
                        <img
                            src="<?= escapar($usuario['foto']) ?>"
                            alt="Foto de perfil atual"
                        >
                    <?php else: ?>
                        <span aria-hidden="true">
                            <?= escapar(
                                mb_strtoupper(
                                    mb_substr($usuario['nome'] ?? 'A', 0, 1)
                                )
                            ) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="foto-editor-info">
                    <h3>Sua identificação</h3>

                    <p>
                        Escolha uma imagem para personalizar seu perfil.
                        Utilize uma foto nítida e adequada.
                    </p>

                    <label for="foto_arquivo" class="botao-foto">
                        Escolher imagem
                    </label>

                    <input
                        type="file"
                        id="foto_arquivo"
                        name="foto_arquivo"
                        accept="image/jpeg,image/png,image/gif,image/webp"
                        aria-describedby="ajuda-foto"
                    >

                    <small id="ajuda-foto">
                        JPG, PNG, GIF ou WebP · Máximo de 2 MB
                    </small>
                </div>

            </div>

        </section>

        <section class="editor-card">

            <div class="editor-card-titulo">
                <div>
                    <span class="editor-etapa">02</span>
                    <h2>Informações pessoais</h2>
                </div>

                <p>Seus dados de cadastro</p>
            </div>

            <div class="campos-perfil-grid">

                <div class="campo-perfil campo-completo">
                    <label for="nome">
                        Nome completo
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        value="<?= escapar($usuario['nome'] ?? '') ?>"
                        maxlength="120"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="campo-perfil campo-completo">
                    <label for="email">
                        E-mail
                        <span>*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= escapar($usuario['email'] ?? '') ?>"
                        maxlength="150"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="campo-perfil">
                    <label for="telefone">Telefone</label>

                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        value="<?= escapar($usuario['telefone'] ?? '') ?>"
                        maxlength="20"
                        autocomplete="tel"
                        placeholder="(00) 00000-0000"
                    >
                </div>

                <div class="campo-perfil">
                    <label for="data_nascimento">
                        Data de nascimento
                    </label>

                    <input
                        type="date"
                        id="data_nascimento"
                        name="data_nascimento"
                        value="<?= escapar($usuario['data_nascimento'] ?? '') ?>"
                        autocomplete="bday"
                    >
                </div>

            </div>

            <p class="campos-observacao">
                <span>*</span> Campos obrigatórios.
            </p>

        </section>

        <div class="editar-perfil-acoes">

            <a href="perfil.php" class="botao-cancelar">
                Cancelar
            </a>

            <button type="submit" class="botao-salvar">
                Salvar alterações
                <span aria-hidden="true">→</span>
            </button>

        </div>

    </form>

</section>

<?php require __DIR__ . '/includes/aluno_rodape.php'; ?>
