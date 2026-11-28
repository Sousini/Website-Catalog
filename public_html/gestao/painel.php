<?php
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../init.php';
require_once ROOT . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Administração - Tipografia Freitas</title>
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">

    <link rel="stylesheet" href="<?= asset('/assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('/assets/css/admin.css') ?>">
    <link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
</head>

<body class="admin">

<header class="admin-header">
    <a href="/gestao/painel" class="admin-logo">
        <img src="/assets/images/Logo.png" alt="Tipografia Freitas" width="140" height="62">
        <span>Painel</span>
    </a>

    <nav class="admin-nav" id="adminNav" aria-label="Menu do painel">
        <a href="/" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i> Ver site</a>
        <a href="/gestao/verificar-imagens"><i class="fas fa-images"></i> Verificar imagens</a>
        <a href="/gestao/sair"><i class="fas fa-right-from-bracket"></i> Sair</a>
    </nav>

    <button type="button" class="admin-menu-btn" id="adminMenuBtn" aria-label="Abrir menu" aria-controls="adminNav" aria-expanded="false">
        <i class="fas fa-bars"></i>
    </button>
</header>

<main class="admin-main">

    <!-- NÚMEROS -->
    <div class="stats" aria-label="Resumo">
        <div class="stat"><strong id="totalProdutos">–</strong><span>Produtos</span></div>
        <div class="stat"><strong id="totalProdutosArtesGraficas">–</strong><span>Artes Gráficas</span></div>
        <div class="stat"><strong id="totalProdutosBrindes">–</strong><span>Brindes</span></div>
        <div class="stat"><strong id="totalTags">–</strong><span>Tags</span></div>
        <div class="stat"><strong id="totalSubtags">–</strong><span>Subtags</span></div>
    </div>

    <!-- SEPARADORES -->
    <div class="tabs" role="tablist">
        <button class="tab-btn active" role="tab" data-tab="adicionar" aria-selected="true">
            <i class="fas fa-plus"></i> <span>Adicionar</span>
        </button>
        <button class="tab-btn" role="tab" data-tab="produtos" aria-selected="false">
            <i class="fas fa-box-open"></i> <span>Produtos</span>
        </button>
        <button class="tab-btn" role="tab" data-tab="tags" aria-selected="false">
            <i class="fas fa-tags"></i> <span>Tags</span>
        </button>
    </div>

    <!-- ================= ADICIONAR ================= -->
    <section id="tab-adicionar" class="tab-content active" role="tabpanel">
        <form id="formProduto" class="painel" novalidate>
            <h2><i class="fas fa-plus"></i> Novo produto</h2>

            <div class="form-grid">
                <div class="col">
                    <div class="campo">
                        <label for="nomeProduto">Nome do produto *</label>
                        <input type="text" id="nomeProduto" maxlength="150" required placeholder="Ex.: Caixa de vinho em kraft">
                        <small>Aparece por baixo da imagem no catálogo.</small>
                    </div>

                    <div class="campo">
                        <span class="label">Secção *</span>
                        <div class="pills" role="radiogroup" aria-label="Secção">
                            <label><input type="radio" name="secaoNovo" value="artes-graficas"><span><i class="fas fa-paint-brush"></i> Artes Gráficas</span></label>
                            <label><input type="radio" name="secaoNovo" value="brindes"><span><i class="fas fa-gift"></i> Brindes</span></label>
                        </div>
                    </div>

                    <div class="campo">
                        <span class="label">Imagem *</span>
                        <label class="dropzone" id="dropzone" for="imagemProduto">
                            <input type="file" id="imagemProduto" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">
                            <span class="dropzone-vazio">
                                <i class="fas fa-cloud-arrow-up"></i>
                                <strong>Clica ou arrasta uma imagem para aqui</strong>
                                <small>JPG, PNG ou WebP · máx. 20 MB</small>
                            </span>
                            <img class="dropzone-img" alt="" hidden>
                        </label>
                        <button type="button" class="link-btn" id="trocarImagemNovo" hidden><i class="fas fa-rotate"></i> Escolher outra imagem</button>
                    </div>
                </div>

                <div class="col">
                    <div class="campo">
                        <span class="label">Tags</span>
                        <div class="chips" id="tagsNovo"></div>
                        <div class="linha-add">
                            <input type="text" id="novaTagRapida" placeholder="Nova tag" maxlength="100">
                            <button type="button" class="btn-icon" id="addTagRapida" aria-label="Criar tag"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="campo">
                        <span class="label">Subtags</span>
                        <div class="chips" id="subtagsNovo"></div>
                        <div class="linha-add">
                            <input type="text" id="novaSubtagRapida" placeholder="Nova subtag" maxlength="100">
                            <select id="paiSubtagRapida" aria-label="Tag pai"><option value="">Tag pai…</option></select>
                            <button type="button" class="btn-icon" id="addSubtagRapida" aria-label="Criar subtag"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="acoes">
                <button type="submit" class="btn-primary" id="submitProduto"><i class="fas fa-check"></i> Adicionar produto</button>
                <button type="button" class="btn-secondary" id="resetForm"><i class="fas fa-eraser"></i> Limpar</button>
            </div>
        </form>
    </section>

    <!-- ================= PRODUTOS ================= -->
    <section id="tab-produtos" class="tab-content" role="tabpanel">
        <div class="painel">
            <div class="toolbar">
                <div class="pills filtro" role="group" aria-label="Filtrar por secção">
                    <button type="button" class="filtro-btn active" data-secao="">Todas</button>
                    <button type="button" class="filtro-btn" data-secao="artes-graficas">Artes Gráficas</button>
                    <button type="button" class="filtro-btn" data-secao="brindes">Brindes</button>
                </div>
                <div class="pesquisa">
                    <i class="fas fa-search"></i>
                    <input type="search" id="pesquisarProdutos" placeholder="Pesquisar produto..." aria-label="Pesquisar produto">
                </div>
                <button type="button" class="btn-secondary btn-sm" id="modoSelecao"><i class="fas fa-check-square"></i> Selecionar</button>
            </div>

            <p class="dica" id="dicaProdutos">Clica num produto para o editar. Para apagar vários, usa “Selecionar”.</p>

            <div class="barra-selecao" id="barraSelecao" hidden>
                <span id="contagemSelecao">0 selecionados</span>
                <div>
                    <button type="button" class="btn-secondary btn-sm" id="cancelarSelecao">Cancelar</button>
                    <button type="button" class="btn-danger btn-sm" id="apagarSelecionados"><i class="fas fa-trash"></i> Apagar</button>
                </div>
            </div>

            <div class="galeria" id="galeriaProdutos"><div class="vazio">A carregar produtos...</div></div>
        </div>
    </section>

    <!-- ================= TAGS ================= -->
    <section id="tab-tags" class="tab-content" role="tabpanel">
        <div class="tags-layout">
            <div class="painel">
                <h2><i class="fas fa-tags"></i> Tags</h2>
                <p class="dica">As tags são os grupos de filtros do catálogo (ex.: Embalagens).</p>
                <div class="linha-add">
                    <input type="text" id="novaTag" placeholder="Nome da nova tag" maxlength="100">
                    <button type="button" class="btn-primary btn-sm" id="criarTag"><i class="fas fa-plus"></i> Criar</button>
                </div>
                <div class="pesquisa"><i class="fas fa-search"></i><input type="search" id="pesquisarTags" placeholder="Pesquisar tags..." aria-label="Pesquisar tags"></div>
                <ul class="lista" id="listaTags"></ul>
            </div>

            <div class="painel">
                <h2><i class="fas fa-tag"></i> Subtags</h2>
                <p class="dica">As subtags são as opções dentro de cada tag (ex.: Caixas, Sacos).</p>
                <div class="linha-add">
                    <input type="text" id="novaSubtag" placeholder="Nome da nova subtag" maxlength="100">
                    <select id="paiNovaSubtag" aria-label="Tag pai"><option value="">Tag pai…</option></select>
                    <button type="button" class="btn-primary btn-sm" id="criarSubtag"><i class="fas fa-plus"></i> Criar</button>
                </div>
                <div class="pesquisa"><i class="fas fa-search"></i><input type="search" id="pesquisarSubtags" placeholder="Pesquisar subtags..." aria-label="Pesquisar subtags"></div>
                <div id="listaSubtags"></div>
            </div>
        </div>
    </section>
</main>

<!-- ================= JANELA DE EDIÇÃO ================= -->
<div class="modal" id="editModal" aria-hidden="true">
    <div class="modal-fundo" data-fechar></div>
    <div class="modal-caixa" role="dialog" aria-modal="true" aria-labelledby="editTitulo">
        <button type="button" class="modal-fechar" data-fechar aria-label="Fechar">&times;</button>
        <h2 id="editTitulo"><i class="fas fa-pen"></i> Editar produto</h2>

        <form id="formEditar" novalidate>
            <input type="hidden" id="editId">
            <div class="form-grid editar">
                <div class="col">
                    <div class="edit-imagem"><img id="editImagemPreview" src="" alt=""></div>
                    <label class="btn-secondary btn-sm bloco">
                        <i class="fas fa-image"></i> Trocar imagem
                        <input type="file" id="editImagem" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" hidden>
                    </label>
                    <small id="editImagemInfo">Se não escolheres, fica a imagem atual.</small>
                </div>
                <div class="col">
                    <div class="campo">
                        <label for="editNome">Nome do produto *</label>
                        <input type="text" id="editNome" maxlength="150" required>
                    </div>
                    <div class="campo">
                        <span class="label">Secção *</span>
                        <div class="pills" role="radiogroup" aria-label="Secção">
                            <label><input type="radio" name="editSecao" value="artes-graficas"><span><i class="fas fa-paint-brush"></i> Artes Gráficas</span></label>
                            <label><input type="radio" name="editSecao" value="brindes"><span><i class="fas fa-gift"></i> Brindes</span></label>
                        </div>
                    </div>
                    <div class="campo">
                        <span class="label">Tags</span>
                        <div class="chips" id="editTags"></div>
                    </div>
                    <div class="campo">
                        <span class="label">Subtags</span>
                        <div class="chips" id="editSubtags"></div>
                    </div>
                </div>
            </div>

            <p class="erro-form" id="editErro" hidden></p>

            <div class="acoes">
                <button type="submit" class="btn-primary" id="editGuardar"><i class="fas fa-check"></i> Guardar alterações</button>
                <button type="button" class="btn-secondary" data-fechar>Cancelar</button>
                <button type="button" class="btn-danger-outline" id="editApagar"><i class="fas fa-trash"></i> Apagar produto</button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="<?= asset('/assets/js/admin.js') ?>"></script>
</body>
</html>
