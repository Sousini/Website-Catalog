/* ======================================================
   Aviso de cookies
   Conteúdo externo (Facebook e Google Maps) só carrega
   depois de o visitante aceitar.
   ====================================================== */
(function () {
    const CHAVE = 'tf_cookies';
    const callbacks = [];

    function ler() {
        try {
            const v = localStorage.getItem(CHAVE);
            if (v) return v;
        } catch (e) {}
        const m = document.cookie.match(/(?:^|;\s*)tf_cookies=(aceite|recusado)/);
        return m ? m[1] : null;
    }

    function gravar(valor) {
        try { localStorage.setItem(CHAVE, valor); } catch (e) {}
        document.cookie = `${CHAVE}=${valor}; path=/; max-age=${60 * 60 * 24 * 180}; SameSite=Lax`;
    }

    function fecharAviso() {
        const el = document.getElementById('avisoCookies');
        if (el) el.remove();
    }

    function aceitar() {
        gravar('aceite');
        fecharAviso();
        document.dispatchEvent(new CustomEvent('tf:cookies', { detail: 'aceite' }));
        callbacks.splice(0).forEach(cb => { try { cb(); } catch (e) { console.error(e); } });
    }

    function recusar() {
        gravar('recusado');
        fecharAviso();
        document.dispatchEvent(new CustomEvent('tf:cookies', { detail: 'recusado' }));
    }

    function mostrarAviso() {
        if (document.getElementById('avisoCookies')) return;
        const el = document.createElement('div');
        el.id = 'avisoCookies';
        el.className = 'aviso-cookies';
        el.setAttribute('role', 'dialog');
        el.setAttribute('aria-live', 'polite');
        el.setAttribute('aria-label', 'Aviso de cookies');
        el.innerHTML = `
            <p>Usamos apenas os cookies necessários para o site funcionar. Se aceitar, mostramos também conteúdo do
            Facebook e o mapa do Google, que usam cookies próprios.</p>
            <div class="aviso-cookies-botoes">
                <button type="button" class="aviso-recusar">Recusar</button>
                <button type="button" class="aviso-aceitar">Aceitar</button>
            </div>`;
        el.querySelector('.aviso-aceitar').addEventListener('click', aceitar);
        el.querySelector('.aviso-recusar').addEventListener('click', recusar);
        document.body.appendChild(el);
    }

    window.tfConsentimento = {
        estado: ler,
        aoAceitar(cb) {
            if (ler() === 'aceite') cb();
            else callbacks.push(cb);
        },
        abrir: mostrarAviso,
        aceitar
    };

    document.addEventListener('DOMContentLoaded', () => {
        if (!ler()) mostrarAviso();
        document.querySelectorAll('[data-abrir-cookies]').forEach(b => b.addEventListener('click', e => {
            e.preventDefault();
            mostrarAviso();
        }));
    });
})();
