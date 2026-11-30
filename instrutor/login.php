<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/autenticacao.php';

if (instrutorAutenticado() !== null) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verificarCsrf();

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erro = 'Informe um e-mail válido.';

    } elseif ($senha === '') {

        $erro = 'Informe sua senha.';

    } else {

        $sql = "SELECT id, nome, email, cpf, senha, status
                FROM instrutores
                WHERE email = :email
                LIMIT 2";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $contas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $instrutor = count($contas) === 1
            ? $contas[0]
            : false;

        if (!$instrutor) {

            $erro = 'E-mail ou senha incorretos.';

        } elseif ($instrutor['status'] !== 'ativo') {

            $erro = 'Conta indisponível.';

        } elseif (!password_verify($senha, $instrutor['senha'])) {

            error_log('[LOGIN] Senha incompatível com o hash.');
            error_log('[LOGIN] ID: ' . $instrutor['id']);
            error_log('[LOGIN] Tamanho da senha: ' . strlen($senha));
            error_log('[LOGIN] Banco: ' .
                $pdo->query('SELECT DATABASE()')->fetchColumn());
            error_log('[LOGIN] Servidor: ' .
                $pdo->query('SELECT @@hostname')->fetchColumn());

            $erro = 'E-mail ou senha incorretos.';

        } else {

            if (!session_regenerate_id(true)) {
                throw new RuntimeException('Falha ao renovar a sessão.');
            }

            $_SESSION = [
                'instrutor_id' => (int) $instrutor['id'],
                'instrutor_nome' => $instrutor['nome'],
                'instrutor_email' => $instrutor['email'],
                'instrutor_cpf' => $instrutor['cpf']
            ];

            $stmt = $pdo->prepare(
                "UPDATE instrutores
                 SET ultimo_acesso = NOW()
                 WHERE id = :id"
            );

            $stmt->execute([
                ':id' => $instrutor['id']
            ]);

            session_write_close();

            header('Location: dashboard.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Instrutor | Nox Gym</title>

    <link rel="stylesheet"
          href="../assets/css/instrutor-login.css">

</head>

<body>

<main class="login-container">

    <div class="login-card">

        <h1>NOX <span>GYM</span></h1>

        <p class="subtitulo">Área do instrutor</p>

        <?php if ($erro !== ''): ?>

            <div class="mensagem-erro" role="alert">
                <?= escapar($erro) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <?php campoCsrf(); ?>

            <div class="campo">

                <label for="email">E-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= escapar($email) ?>"
                    placeholder="Digite seu e-mail"
                    maxlength="150"
                    autocomplete="username"
                    required
                >

            </div>

            <div class="campo">

                <label for="senha">Senha</label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit">Entrar</button>

        </form>

        <a href="../index.php" class="voltar">
            Voltar ao site
        </a>

    </div>

</main>

</body>

</html>