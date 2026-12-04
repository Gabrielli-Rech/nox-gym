<?php $pageTitle = 'Nox Gym | Sobre';
require_once __DIR__ . '/includes/conteudos_publicos.php';
require_once __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
    <div class="container"><span class="eyebrow">Nossa essência</span>
        <h1>Mais que treino.<br>É mentalidade.</h1>
        <p>A Nox Gym nasce da ideia de que evolução é resultado de disciplina, ambiente e propósito.</p>
    </div>
</section>
<section class="section">
    <div class="container split">
        <div><span class="section-kicker"><?= conteudo('sobre_historia', 'subtitulo', 'Quem somos') ?></span>
            <h2><?= conteudo('sobre_historia', 'titulo', 'Construída para quem não para.') ?></h2>
            <p><?= conteudo('sobre_historia', 'texto', 'Somos uma academia orientada à alta performance, com foco em oferecer uma experiência de treinamento acolhedora, consistente e preparada para diferentes objetivos.') ?></p>
            <p>Nosso compromisso é incentivar hábitos saudáveis e apoiar cada pessoa em sua própria jornada, respeitando seus limites e celebrando sua evolução.</p><a class="btn" href="contato.php">Fale com a equipe</a>
        </div><img src="<?= imagemConteudo('sobre_historia', 'assets/img/academia.jpg') ?>" alt="Ambiente de academia">
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="container grid">
        <article class="card">
            <div class="card-body"><span class="card-tag">01 / Missão</span>
                <h3>Desenvolver</h3>
                <p>Promover saúde e evolução por meio de experiências de treinamento de qualidade.</p>
            </div>
        </article>
        <article class="card">
            <div class="card-body"><span class="card-tag">02 / Visão</span>
                <h3>Inspirar</h3>
                <p>Ser referência em ambiente de treinamento e compromisso com resultados sustentáveis.</p>
            </div>
        </article>
        <article class="card">
            <div class="card-body"><span class="card-tag">03 / Valores</span>
                <h3>Respeitar</h3>
                <p>Disciplina, respeito, consistência, segurança e evolução contínua.</p>
            </div>
        </article>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>