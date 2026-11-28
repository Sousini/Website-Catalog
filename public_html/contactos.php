<?php
$title = "Contactos - Tipografia Freitas";
$description = "Contacte a Tipografia Freitas: R. Monte de Alvar 769, 4805-368 Ronfe. Telefone +351 253 532 312, geral@tipografiafreitas.com. Aberto de segunda a sexta, 9h-12h e 14h-17h.";
$canonical = "/contactos";
$page_js = "mapa.js";
$page_css = "contactos.css"; // CSS específico desta página
include __DIR__ . '/includes/header.php';
?>

<div class="layer"></div>

<!-- contactos -->
<div class="contactos reveal-hero">
    <div class="contactos-text">
        <h2>CONTACTOS</h2>
        <hr class="contactos-line">
        <p>
            Precisa de uma equipa de Design? Está mais que bem-vindo a entrar em contacto connosco!
        </p>
    </div>
</div>

<div class="content-wrap">

    <div class="essential">

        <div class="morada reveal-stagger">
            
            <a href="https://maps.app.goo.gl/ZD4LxJhaFFQoR9WF9" target="_blank" rel="noopener" aria-label="Ver no mapa">
                <div class="morada-logo"></div>
            </a>
            
            <h2>VISITE-NOS</h2>
            <p>
                Abertos das 09:00h até às 12:00h <br>
                E das 14:00h até às 17:00h
            </p>
            <p class="texto-verde">
                R. Monte de Alvar 769 <br>
                4805-368 Ronfe
            </p>
        </div>

        <div class="telefone reveal-stagger">
            
            <a href="tel:+351253532312" aria-label="Ligar">
            <div class="telefone-logo"></div>
            </a>
            
            <h2>LIGUE-NOS</h2>
            <p>Para expor as suas questões</p>
            <p class="texto-verde"><a href="tel:+351253532312">+351 253 532 312</a></p>
        </div>

        <div class="email reveal-stagger">
            
            <a href="mailto:geral@tipografiafreitas.com" aria-label="Enviar email">
                <div class="email-logo"></div>
            </a>
            
            <h2>CONTACTE-NOS</h2>
            <p>Para pedir orçamento</p>
            <p class="texto-verde"><a href="mailto:geral@tipografiafreitas.com">geral@tipografiafreitas.com</a></p>
        </div>

    </div>

    <div class="mapa-wrap reveal-slide-right">
        <div class="mapa" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2991.061730111898!2d-8.40078912340364!3d41.43788219286076!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd24f74b6b5fe0a5%3A0x5a612cad0b2e5fdb!2sR.%20Monte%20de%20Alvar%20769%2C%204805-368%20Ronfe!5e0!3m2!1spt-PT!2spt!4v1768400396663!5m2!1spt-PT!2spt">
            <div class="mapa-placeholder">
                <p><strong>R. Monte de Alvar 769, 4805-368 Ronfe</strong></p>
                <p>O mapa é fornecido pelo Google, que pode usar cookies.</p>
                <div class="mapa-botoes">
                    <button type="button" class="mapa-mostrar">Mostrar mapa</button>
                    <a href="https://maps.app.goo.gl/ZD4LxJhaFFQoR9WF9" target="_blank" rel="noopener">Abrir no Google Maps</a>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>