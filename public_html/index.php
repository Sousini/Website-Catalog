<?php
$title = "Tipografia Freitas | Gráfica em Ronfe desde 1979";
$description = "Gráfica em Ronfe (Guimarães) desde 1979. Design gráfico, impressão offset, digital e UV, corte e gravação a laser, corte e vinco, acabamentos e brindes personalizados. Certificação FSC®.";
$canonical = "/";

/* CSS específico desta página */
$page_css = "homev2.css";

/* JS específico desta página */
$page_js = [
    "home.js",
    "facebook.js"
];

/* incluir header */
include __DIR__ . '/includes/header.php';
?>

<!-- ================= SLIDESHOW ================= -->
<div class="slideshow-css">
    <div class="slide fade">
        <img src="/assets/images/maquina.jpg" alt="Máquina de impressão da Tipografia Freitas" fetchpriority="high">
    </div>

    <div class="slide fade">
        <img src="/assets/images/maquinaAntiga.jpg" alt="Máquina de impressão antiga" loading="lazy">
    </div>

    <div class="slide fade">
        <img src="/assets/images/aCatalogos.jpeg" alt="Catálogos impressos" loading="lazy">
    </div>

    <div class="hero-texto">
        <h1>Design e impressão<br><span class="destaque">desde 1979</span></h1>
        <p>Pré-impressão, impressão offset, digital e UV, corte e gravação a laser, acabamentos e brindes — tudo feito em Ronfe.</p>
        <div class="hero-botoes">
            <a class="hero-btn hero-btn-principal" href="/catalogo/artes-graficas">Ver catálogo</a>
            <a class="hero-btn hero-btn-secundario" href="mailto:geral@tipografiafreitas.com?subject=Pedido%20de%20or%C3%A7amento">Pedir orçamento</a>
        </div>
    </div>
</div>

<!-- ================= ABOUT ================= -->
<div class="about">
    <div class="about-imagem reveal-slide-left">
        <img class="empresa-imagem parallax"
             data-speed="0.05"
             src="/assets/images/empresa.jpg"
             alt="Instalações da Tipografia Freitas" loading="lazy" width="1200" height="800">
    </div>

    <div class="about-text reveal">
        <h2>Fundada em 1979, a Tipografia Freitas é hoje uma referência no mercado nacional, quer pelos seus equipamentos, quer pelos seus serviços e qualidade.</h2>
        
            <p>Equipada com o avançado sistema de pré-impressão e as melhores máquinas de impressão offset e digital disponíveis, conseguimos responder a qualquer solicitação, mais rápido, mais barato e com mais qualidade do que qualquer outra empresa gráfica a norte de Portugal.
            <br>Com uma equipa jovem e dinâmica estamos sempre ao seu dispor dos clientes para, juntos, desenvolver soluções à medida de cada um, reduzindo desperdícios e apontando para soluções mais económicas.</p>
            
            <h3>Temos para si uma equipa de design gráfico capaz de receber qualquer ficheiro ou desenvolver qualquer trabalho, acompanhados também por um departamento de impressão inovador e experiente.</h3>
    </div>
</div>

<!-- ================= HISTÓRIA ================= -->
<div class="historia">
    <h2 class="historiah1 reveal">A NOSSA HISTÓRIA</h2>
    <img class="historialogos reveal"
         src="/assets/images/historialogos.png"
         alt="Evolução do logótipo da Tipografia Freitas" loading="lazy">
</div>

<!-- ================= SERVIÇOS ================= -->
<section class="servicos">
    <div class="servicos-grid" id="servicosGrid"></div>
</section>

<!-- ================= FSC ================= -->
<div class="fsc-certificate">
    <div class="fsc-img reveal-slide-left">
        <img class="imgfsc parallax"
             src="/assets/images/fsc.jpg"
             alt="Certificação FSC" loading="lazy" width="1124" height="1200">
        <p class="fsc-license">FSC®-C195795</p>
    </div>

    <div class="fsc-text reveal">
        <h2>Certificação FSC</h2>
        <p>
            É com grande satisfação que anunciamos que a Tipografia Freitas concluiu o processo de Certificação FSC® - C195795 (Forest Stewardship Council).
        </p>

        <p>
            
            O FSC® é uma organização internacional sem fins lucrativos dedicada a promover uma gestão ambientalmente adequada, socialmente benéfica e economicamente viável das florestas em todo o mundo...
        </p>

        <p>
            Com a Certificação FSC®, damos um passo significativo em direção a um futuro melhor para as próximas gerações e convidamos todos a unir-se a nós nessa jornada de preservação e cuidado com os recursos florestais do nosso planeta.
        </p>
        
        <a id="pdf-button" href="/assets/docs/certificacao.pdf" target="_blank" rel="noopener">
          PDF Certificação
        </a>
    </div>
</div>

<!-- ================= REDES SOCIAIS ================= -->
<section class="socials redes-home">
    <div class="instagram-feed">

        <!-- FACEBOOK ESQUERDA -->
        <div class="fb-page-container reveal-slide-left">
            <div class="fb-page"
                 data-href="https://www.facebook.com/TipografiaFreitas"
                 data-tabs="timeline"
                 data-height="500"
                 data-adapt-container-width="true">
            </div>
        </div>

        <!-- CENTRO -->
        <div class="texto reveal">
            <h2 class="socials-title">VISITE AS NOSSAS REDES SOCIAIS</h2>

            <div class="redes-sociais">

                <div class="slot">
                    <a href="https://www.instagram.com/tipografiafreitas/" target="_blank" rel="noopener">
                        <img src="/assets/images/instagram.png" alt="Instagram Tipografia Freitas" loading="lazy">
                    </a>
                    <p>@tipografiafreitas</p>
                </div>

                <div class="slot">
                    <a href="https://www.facebook.com/TipografiaFreitas/" target="_blank" rel="noopener">
                        <img src="/assets/images/facebook.png" alt="Facebook Tipografia Freitas" loading="lazy">
                    </a>
                    <p>Tipografia Freitas</p>
                </div>

                <div class="slot">
                    <a href="https://www.instagram.com/sss.arts16/" target="_blank" rel="noopener">
                        <img src="/assets/images/instagram.png" alt="Instagram SSS Arts" loading="lazy">
                    </a>
                    <p>@sss.arts16</p>
                </div>

                <div class="slot">
                    <a href="https://www.facebook.com/profile.php?id=61586573735507" target="_blank" rel="noopener">
                        <img src="/assets/images/facebook.png" alt="Facebook SSS Arts" loading="lazy">
                    </a>
                    <p>Sssarts.16</p>
                </div>

            </div>
        </div>

        <!-- FACEBOOK DIREITA -->
        <div class="fb-page-container reveal-slide-right">
            <div class="fb-page"
                 data-href="https://www.facebook.com/profile.php?id=61586573735507"
                 data-tabs="timeline"
                 data-height="500"
                 data-adapt-container-width="true">
            </div>
        </div>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>