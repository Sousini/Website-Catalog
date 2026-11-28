// Animações de entrada: cada bloco aparece uma vez e fica visível
const semAnimacao = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function mostrarTudo(selector) {
    document.querySelectorAll(selector).forEach(el => el.classList.add('active'));
}

// Fade + Slide (texto)
function setupReveal(elementsSelector, options = { threshold: 0.15 }) {
    if (semAnimacao || !('IntersectionObserver' in window)) return mostrarTudo(elementsSelector);

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, options);

    document.querySelectorAll(elementsSelector).forEach(el => observer.observe(el));
}

// Parallax (imagem)
function setupParallax(elementsSelector) {
    if (semAnimacao) return;
    const elements = document.querySelectorAll(elementsSelector);
    let agendado = false;
    window.addEventListener('scroll', () => {
        if (agendado) return;
        agendado = true;
        requestAnimationFrame(() => {
            elements.forEach(element => {
                const speed = parseFloat(element.getAttribute('data-speed')) || 0;
                element.style.transform = `translateY(${window.scrollY * speed}px)`;
            });
            agendado = false;
        });
    }, { passive: true });
}

// Stagger (itens em sequência)
function setupStagger(elementsSelector, delay = 100) {
    if (semAnimacao || !('IntersectionObserver' in window)) return mostrarTudo(elementsSelector);

    const elements = document.querySelectorAll(elementsSelector);
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const index = Array.prototype.indexOf.call(elements, entry.target);
                setTimeout(() => entry.target.classList.add('active'), Math.max(0, index) * delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    elements.forEach(el => observer.observe(el));
}

setupReveal('.reveal-hero, .reveal, .reveal-slide-left, .reveal-slide-right');
setupStagger('.reveal-stagger', 150);
