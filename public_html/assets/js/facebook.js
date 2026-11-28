/* ======================================================
   Facebook: só carrega se o visitante aceitar cookies
   e quando a secção está perto de aparecer no ecrã
   ====================================================== */
(function () {
    const alvo = document.querySelector('.fb-page');
    const seccao = document.querySelector('.redes-home');
    if (!alvo) return;

    let carregado = false;

    function carregarFacebook() {
        if (carregado) return;
        carregado = true;
        window.fbAsyncInit = function () {
            FB.init({ xfbml: true, version: 'v18.0' });
        };
        const js = document.createElement('script');
        js.id = 'facebook-jssdk';
        js.async = true;
        js.defer = true;
        js.crossOrigin = 'anonymous';
        js.src = 'https://connect.facebook.net/pt_PT/sdk.js';
        document.body.appendChild(js);
    }

    function quandoVisivel() {
        if ('IntersectionObserver' in window) {
            const obs = new IntersectionObserver(entradas => {
                if (entradas.some(e => e.isIntersecting)) {
                    obs.disconnect();
                    carregarFacebook();
                }
            }, { rootMargin: '600px 0px' });
            obs.observe(alvo);
        } else {
            carregarFacebook();
        }
    }

    const consent = window.tfConsentimento;
    if (!consent || consent.estado() !== 'aceite') {
        seccao?.classList.add('sem-facebook');
    }
    if (consent) {
        consent.aoAceitar(() => {
            seccao?.classList.remove('sem-facebook');
            quandoVisivel();
        });
    } else {
        quandoVisivel();
    }
})();
