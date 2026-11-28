<?php
$secao = $_GET['secao'] ?? 'artes-graficas';

$catalogo = [
  'brindes' => [
    'titulo'    => 'Brindes',
    'descricao' => 'Brindes personalizados da Tipografia Freitas: veja exemplos de trabalhos e peça orçamento.'
  ],
  'artes-graficas' => [
    'titulo'    => 'Artes Gráficas',
    'descricao' => 'Artes gráficas da Tipografia Freitas: embalagens, economato, divulgação, linha alimentar, têxteis e mais.'
  ]
];

if (!array_key_exists($secao, $catalogo)) {
  $secao = 'artes-graficas';
}

$data = $catalogo[$secao];

$title = $data['titulo'] . " - Catálogo - Tipografia Freitas";
$description = $data['descricao'];
$canonical = "/catalogo/" . $secao;
$og_image = $secao === 'brindes' ? '/assets/images/brindes.jpg' : '/assets/images/artes.jpg';

$page_css = "produtos.css";
/* JS específico desta página */
$page_js = "catalog.js";

include __DIR__ . '/../includes/header.php';



?>

<main class="catalogo-section" data-secao="<?= htmlspecialchars($secao) ?>">

  <h1 class="sr-only"><?= htmlspecialchars($data['titulo']) ?></h1>


  <aside id="filters" class="catalogo-filters">

    <div class="catalogo-pesquisa">
        <label for="pesquisaCatalogo" class="sr-only">Pesquisar produto</label>
        <input type="search" id="pesquisaCatalogo" placeholder="Pesquisar produto..." autocomplete="off">
    </div>

    <div class="secao-switch-wrapper">
        <div class="secao-switch">
            <button class="switch-btn <?= $secao === 'artes-graficas' ? 'active' : '' ?>" data-secao="artes-graficas">
                Artes Gráficas
            </button>
            <button class="switch-btn <?= $secao === 'brindes' ? 'active' : '' ?>" data-secao="brindes">
                Brindes
            </button>
        </div>
    </div>
    
  </aside>

  <div class="filters-overlay"></div>

  <section id="gallery" class="catalogo-gallery"></section>

</main>

<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Imagem do produto">
  <button type="button" class="lightbox-close" aria-label="Fechar">&times;</button>
  <button type="button" class="lightbox-prev" aria-label="Anterior">&#10094;</button>
  <img class="lightbox-img" src="" alt="">
  <button type="button" class="lightbox-next" aria-label="Seguinte">&#10095;</button>
  <div class="lightbox-rodape">
    <p class="lightbox-title"></p>
    <a class="lightbox-orcamento" href="mailto:geral@tipografiafreitas.com">Pedir orçamento deste produto</a>
  </div>
</div>

<button class="filter-toggle-btn">Filtros</button>

<?php include __DIR__ . '/../includes/footer.php'; ?>