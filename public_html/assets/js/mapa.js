/* Mapa do Google: só carrega com autorização (cookies aceites ou clique no botão) */
(function () {
    const caixa = document.querySelector('.mapa[data-src]');
    if (!caixa) return;

    function carregarMapa() {
        if (caixa.querySelector('iframe')) return;
        const f = document.createElement('iframe');
        f.src = caixa.dataset.src;
        f.title = 'Mapa da Tipografia Freitas';
        f.loading = 'lazy';
        f.allowFullscreen = true;
        f.referrerPolicy = 'no-referrer-when-downgrade';
        caixa.innerHTML = '';
        caixa.appendChild(f);
    }

    caixa.querySelector('.mapa-mostrar')?.addEventListener('click', carregarMapa);
    window.tfConsentimento?.aoAceitar(carregarMapa);
})();
