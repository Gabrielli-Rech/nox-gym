
document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');

    if (!menuButton || !navigation) {
        return;
    }

    function abrirMenu() {
        navigation.classList.add('open');
        menuButton.setAttribute('aria-expanded', 'true');
        menuButton.setAttribute('aria-label', 'Fechar menu');
        menuButton.querySelector('span').textContent = '✕';
    }

    function fecharMenu() {
        navigation.classList.remove('open');
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Abrir menu');
        menuButton.querySelector('span').textContent = '☰';
    }

    function menuEstaAberto() {
        return navigation.classList.contains('open');
    }

    menuButton.addEventListener('click', () => {
        if (menuEstaAberto()) {
            fecharMenu();
        } else {
            abrirMenu();
        }
    });

    // Fecha o menu ao selecionar uma página.
    navigation.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', fecharMenu);
    });

    // Fecha o menu com a tecla Escape.
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menuEstaAberto()) {
            fecharMenu();
            menuButton.focus();
        }
    });

    // Fecha o menu ao voltar para a versão desktop.
    window.addEventListener('resize', () => {
        if (window.innerWidth > 760) {
            fecharMenu();
        }
    });
});
