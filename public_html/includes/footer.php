<?php
require_once __DIR__ . '/funcoes.php';
$page_js = $page_js ?? null;
?>

<footer>
    <div class="info">
        <h3>Tipografia Freitas</h3>

        <p>
            <a href="https://maps.app.goo.gl/ZD4LxJhaFFQoR9WF9" target="_blank" rel="noopener" aria-label="Ver no mapa">
                <img src="/assets/images/address.png" alt="" width="27" height="25">
            </a>
            R. Monte de Alvar 769, 4805-368 Ronfe
        </p>

        <p>
            <a href="tel:+351253532312" aria-label="Ligar">
                <img src="/assets/images/phone.png" alt="" width="25" height="25">
            </a>
            <a class="footer-link" href="tel:+351253532312">+351 253 532 312</a>
        </p>

        <p>
            <a href="mailto:geral@tipografiafreitas.com" aria-label="Enviar email">
                <img src="/assets/images/email.png" alt="" width="25" height="25">
            </a>
            <a class="footer-link" href="mailto:geral@tipografiafreitas.com">geral@tipografiafreitas.com</a>
        </p>

        <p class="footer-legal">
            <a href="#" data-abrir-cookies>Definições de cookies</a>
        </p>

        <p class="footer-copy">© <?= date('Y') ?> Tipografia Freitas</p>
    </div>

    <div class="socials">
        <a href="https://www.facebook.com/TipografiaFreitas/" target="_blank" rel="noopener" aria-label="Facebook">
            <img src="/assets/images/facebook.png" alt="Facebook" width="36" height="36">
        </a>

        <a href="https://www.instagram.com/tipografiafreitas/" target="_blank" rel="noopener" aria-label="Instagram">
            <img src="/assets/images/instagram.png" alt="Instagram" width="36" height="36">
        </a>
    </div>
</footer>

<!-- JS GLOBAL -->
<script src="<?= asset('/assets/js/consentimento.js') ?>" defer></script>
<script src="<?= asset('/assets/js/script.js') ?>" defer></script>
<script src="<?= asset('/assets/js/animations.js') ?>" defer></script>

<!-- JS ESPECÍFICO DA PÁGINA -->
<?php foreach ((array) $page_js as $js): ?>
    <?php if ($js): ?>
    <script src="<?= asset('/assets/js/' . $js) ?>" defer></script>
    <?php endif; ?>
<?php endforeach; ?>

</body>
</html>
