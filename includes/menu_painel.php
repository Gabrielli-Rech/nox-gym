<?php

$prefixo = $prefixo ?? '../';
$areaInstrutor = $areaInstrutor ?? false;

if ($areaInstrutor) {

    $gruposMenu = [
        'MENU PRINCIPAL' => [
            'dashboard.php' => [
                'nome' => 'Dashboard',
                'icone' => '⌂'
            ],
            'alunos.php' => [
                'nome' => 'Alunos',
                'icone' => '♧'
            ],
            'treinos.php' => [
                'nome' => 'Treinos',
                'icone' => '▦'
            ],
        ],
    ];

} else {

    $gruposMenu = [
        'MENU PRINCIPAL' => [
            'dashboard.php' => [
                'nome' => 'Dashboard',
                'icone' => '⌂'
            ],
            'administradores/index.php' => [
                'nome' => 'Administradores',
                'icone' => '♙'
            ],
            'instrutores/index.php' => [
                'nome' => 'Instrutores',
                'icone' => '♟'
            ],
            'mensagens/index.php' => [
                'nome' => 'Mensagens',
                'icone' => '✉'
            ],
            'conteudos/index.php' => [
                'nome' => 'Conteúdos',
                'icone' => '▤'
            ],
        ],

        'GESTÃO' => [
            'alunos/index.php' => [
                'nome' => 'Alunos',
                'icone' => '♧'
            ],
            'planos/index.php' => [
                'nome' => 'Planos',
                'icone' => '▣'
            ],
            'assinaturas/index.php' => [
                'nome' => 'Assinaturas',
                'icone' => '▤'
            ],
            'modalidades/index.php' => [
                'nome' => 'Modalidades',
                'icone' => '◈'
            ],
            'pagamentos/index.php' => [
                'nome' => 'Pagamentos',
                'icone' => 'R$'
            ],
            'exercicios/index.php' => [
                'nome' => 'Exercícios',
                'icone' => '✳'
            ],
            'treinos/index.php' => [
                'nome' => 'Treinos',
                'icone' => '▦'
            ],
        ],
    ];
}

$rotas = [];

foreach ($gruposMenu as $itens) {
    foreach ($itens as $rota => $dados) {
        $rotas[$rota] = $dados['nome'];
    }
}
