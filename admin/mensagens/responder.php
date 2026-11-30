
<?php

require_once __DIR__ . '/../inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

verificarCsrf();

$id = idConsulta();
$resposta = trim(entrada($_POST, 'resposta'));

if ($resposta === '') {
    $_SESSION['aviso_nox'] = 'Escreva uma resposta antes de salvar.';
    redirecionar('visualizar.php?id=' . $id);
}

if (mb_strlen($resposta) > 10000) {
    $_SESSION['aviso_nox'] = 'A resposta ultrapassou o limite de caracteres.';
    redirecionar('visualizar.php?id=' . $id);
}

$pdo->beginTransaction();

try {
    $mensagem = exigirRegistro(
        consulta(
            $pdo,
            'SELECT id FROM mensagens_contato WHERE id = ? FOR UPDATE',
            [$id]
        )->fetch()
    );

    consulta(
        $pdo,
        'INSERT INTO respostas_mensagens
            (mensagem_id, administrador_id, resposta)
         VALUES (?, ?, ?)',
        [
            $id,
            (int) $_SESSION['admin_id'],
            $resposta
        ]
    );

    gravarRegistro(
        $pdo,
        'mensagens_contato',
        ['status' => 'respondida'],
        $id
    );

    logAdmin($pdo, 'mensagem_respondida', $id);

    $pdo->commit();

    $_SESSION['aviso_nox'] = 'Resposta salva com sucesso.';

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    throw $e;
}

redirecionar('visualizar.php?id=' . $id);
