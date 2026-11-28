// Escapar texto antes de o pôr em innerHTML
function esc(texto) {
    return String(texto ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Imagem de substituição se o ficheiro faltar
const IMAGEM_EM_FALTA = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300"><rect width="100%" height="100%" fill="#163236"/>' +
    '<text x="50%" y="50%" fill="#a9c7c6" font-family="sans-serif" font-size="18" text-anchor="middle" dominant-baseline="middle">Imagem indisponível</text></svg>'
);

const gallery = document.getElementById('gallery');
const filtersContainer = document.getElementById('filters');
const filterToggleBtn = document.querySelector('.filter-toggle-btn');
let selectedFiltersDiv = document.getElementById('selectedFilters');
let clearFiltersBtn = document.getElementById('clearFiltersBtn');
let productsCount = document.getElementById('productsCount');

let produtos = [];
let selectedFilters = {};
let currentImages = [];
let currentIndex = 0;

// ================= MOBILE TOGGLE =================
if (filterToggleBtn) {
    filterToggleBtn.onclick = () => {
        filtersContainer.classList.toggle('active');
    };
}

// ================= CARREGAR PRODUTOS (SIMPLES) =================
async function carregarProdutos() {
    try {
        const secao = document.querySelector('.catalogo-section')?.dataset.secao;

        const res = await fetch(`/api/produto/get_produtos.php?secao=${secao}`);
        produtos = await res.json();

        const estruturaFiltros = extrairEstruturaFiltros(produtos);
        renderFiltros(estruturaFiltros);
        renderImages();
        renderSelectedFilters();

        if (productsCount) {
            atualizarContadorProdutos();
        }

    } catch (error) {
        console.error('Erro ao carregar produtos:', error);
        gallery.innerHTML = '<p style="text-align:center;color:#ffffff;padding:20px;">Erro ao carregar produtos.</p>';
    }
}

// ================= ESTRUTURA DE FILTROS =================
function extrairEstruturaFiltros(produtos) {
    const estrutura = {};
    
    produtos.forEach(produto => {
        produto.tags.forEach(tagNome => {
            if (!estrutura[tagNome]) {
                estrutura[tagNome] = {
                    nome: tagNome,
                    subtags: new Set()
                };
            }
            
            if (produto.subtags && produto.subtags[tagNome]) {
                produto.subtags[tagNome].forEach(subtag => {
                    estrutura[tagNome].subtags.add(subtag);
                });
            }
        });
    });
    
    for (let tag in estrutura) {
        estrutura[tag].subtags = Array.from(estrutura[tag].subtags).sort((a,b) => a.localeCompare(b,'pt')); 
        
        // ADICIONAR: Sempre incluir a opção "All" para TODAS as tags
        if (estrutura[tag].subtags.length > 0) {
            // Para tags com subtags, adicionar "All" no início
            estrutura[tag].subtags.unshift("Todos");
        } else {
            // Para tags sem subtags, criar um array com apenas "All"
            estrutura[tag].subtags = ["Todos"];
        }
    }
    
    return estrutura;
}

// ================= RENDER FILTROS (COM BOTÕES) =================
/*function renderFiltros(estrutura) {
    if (!document.getElementById('selectedFiltersContainer')) {
        const selectedContainer = document.createElement('div');
        selectedContainer.id = 'selectedFiltersContainer';
        selectedContainer.className = 'selected-filters-container';
        selectedContainer.innerHTML = `
            <div class="selected-filters-title">Filtros Ativos</div>
            <div id="selectedFilters" class="selected-filters"></div>
            <button id="clearFiltersBtn" class="clear-filters-btn">Limpar Filtros</button>
        `;
        filtersContainer.prepend(selectedContainer);
        
        selectedFiltersDiv = document.getElementById('selectedFilters');
        clearFiltersBtn = document.getElementById('clearFiltersBtn');
        
        if (clearFiltersBtn) {
            clearFiltersBtn.onclick = limparTodosFiltros;
        }
        
        
    }
    
    if (!document.getElementById('productsCount')) {
        const countDiv = document.createElement('div');
        countDiv.id = 'productsCount';
        countDiv.className = 'products-count';
        countDiv.textContent = 'Carregando...';
        filtersContainer.appendChild(countDiv);
        
        productsCount = document.getElementById('productsCount');
    }
    
    filtersContainer.querySelectorAll('.filter-section').forEach(section => section.remove());
    
    Object.values(estrutura).sort((a,b) => a.nome.localeCompare(b.nome,'pt')).forEach(categoria => {
        const section = document.createElement('div');
        section.className = 'filter-section';
        
        const header = document.createElement('div');
        header.className = 'filter-header';
        header.innerHTML = `<h3>${esc(categoria.nome)}</h3><span class="toggle-icon">▼</span>`;
        
        const content = document.createElement('div');
        content.className = 'filter-content';
        
        const buttonsContainer = document.createElement('div');
        buttonsContainer.className = 'filter-buttons-container';
        
        categoria.subtags.forEach((subtag, index) => {
            const filterBtn = document.createElement('button');
            filterBtn.className = 'filter-btn';
            filterBtn.dataset.tag = categoria.nome;
            filterBtn.dataset.subtag = subtag;
            filterBtn.style.setProperty('--delay', `${index * 0.05}s`);
            
            filterBtn.innerHTML = `
                <div class="filter-btn-content">
                    <span class="filter-text">${esc(subtag)}</span>
                    <span class="checkmark">✓</span>
                </div>
            `;
            
            // Verifica se este filtro está selecionado
            const isSelected = selectedFilters[categoria.nome]?.includes(subtag);
            if (isSelected) {
                filterBtn.classList.add('active');
            }
            
            filterBtn.onclick = () => {
                const isActive = filterBtn.classList.contains('active');
                filterBtn.classList.toggle('active');
                
                if (subtag === "Todos") {
                    // Se clicar em "All", desmarca todas as outras subtags desta categoria
                    if (!isActive) {
                        // Selecionar "All"
                        toggleAllFilter(categoria.nome, true);
                    } else {
                        // Desmarcar "All"
                        toggleAllFilter(categoria.nome, false);
                    }
                } else {
                    // Se clicar em uma subtag específica, desmarca "All" se estiver selecionado
                    if (selectedFilters[categoria.nome]?.includes("Todos")) {
                        toggleAllFilter(categoria.nome, false);
                    }
                    toggleFilter(categoria.nome, subtag, !isActive);
                }
            };
            
            buttonsContainer.appendChild(filterBtn);
            filterBtn.style.animation = 'none';
            void filterBtn.offsetWidth;
            filterBtn.style.animation = '';
        });
        
        content.appendChild(buttonsContainer);
        
        // ================= TOGGLE SUAVE MELHORADO =================
        header.onclick = () => {
            const isActive = section.classList.contains('active');

            if (isActive) {
                // Fechar com animação suave
                content.style.maxHeight = content.scrollHeight + "px";
                // Força reflow
                void content.offsetHeight;
                requestAnimationFrame(() => {
                    content.style.maxHeight = "0";
                    content.style.paddingTop = "0";
                });
                
                setTimeout(() => {
                    section.classList.remove('active');
                    content.classList.remove('active');
                }, 300);
            } else {
                // Abrir com animação suave
                section.classList.add('active');
                content.classList.add('active');
                
                content.style.maxHeight = "0";
                // Força reflow para garantir que a animação funcione
                void content.offsetHeight;
                
                requestAnimationFrame(() => {
                    content.style.maxHeight = content.scrollHeight + "px";
                    content.style.paddingTop = "10px";
                });
            }
        };
        
        section.appendChild(header);
        section.appendChild(content);
        
        const countDiv = document.getElementById('productsCount');
        if (countDiv) {
            filtersContainer.insertBefore(section, countDiv);
        } else {
            filtersContainer.appendChild(section);
        }
    });
    
    

    // ================= BOTÃO FECHAR MOBILE =================
    if (window.innerWidth <= 1024) {
        // Remove botão de fechar anterior se existir
        const existingCloseBtn = filtersContainer.querySelector('.close-filters-btn');
        if (existingCloseBtn) {
            existingCloseBtn.remove();
        }
        
        const closeBtn = document.createElement('button');
        closeBtn.className = 'close-filters-btn';
        closeBtn.innerHTML = '×';
        closeBtn.onclick = () => {
            filtersContainer.classList.remove('active');
        };
        filtersContainer.insertBefore(closeBtn, filtersContainer.firstChild);
    }
}*/
function renderFiltros(estrutura) {
    if (!document.getElementById('selectedFiltersContainer')) {
        const selectedContainer = document.createElement('div');
        selectedContainer.id = 'selectedFiltersContainer';
        selectedContainer.className = 'selected-filters-container';
        selectedContainer.innerHTML = `
            <div class="selected-filters-title">Filtros Ativos</div>
            <div id="selectedFilters" class="selected-filters"></div>
            <button id="clearFiltersBtn" class="clear-filters-btn">Limpar Filtros</button>
        `;
        filtersContainer.prepend(selectedContainer);
        
        selectedFiltersDiv = document.getElementById('selectedFilters');
        clearFiltersBtn = document.getElementById('clearFiltersBtn');
        
        if (clearFiltersBtn) {
            clearFiltersBtn.onclick = limparTodosFiltros;
        }
    }
    
    if (!document.getElementById('productsCount')) {
        const countDiv = document.createElement('div');
        countDiv.id = 'productsCount';
        countDiv.className = 'products-count';
        countDiv.textContent = 'Carregando...';
        filtersContainer.appendChild(countDiv);
        
        productsCount = document.getElementById('productsCount');
    }
    
    filtersContainer.querySelectorAll('.filter-section').forEach(section => section.remove());
    
    Object.values(estrutura).sort((a,b) => a.nome.localeCompare(b.nome,'pt')).forEach((categoria, sectionIndex) => {
        const section = document.createElement('div');
        section.className = 'filter-section';
        
        const header = document.createElement('div');
        header.className = 'filter-header';
        header.innerHTML = `<h3>${esc(categoria.nome)}</h3><span class="toggle-icon">▼</span>`;
        
        const content = document.createElement('div');
        content.className = 'filter-content';
        
        const buttonsContainer = document.createElement('div');
        buttonsContainer.className = 'filter-buttons-container';
        
        categoria.subtags.forEach((subtag, index) => {
            const filterBtn = document.createElement('button');
            filterBtn.className = 'filter-btn';
            filterBtn.dataset.tag = categoria.nome;
            filterBtn.dataset.subtag = subtag;
            filterBtn.style.setProperty('--delay', `${index * 0.05}s`);
            
            filterBtn.innerHTML = `
                <div class="filter-btn-content">
                    <span class="filter-text">${esc(subtag)}</span>
                    <span class="checkmark">✓</span>
                </div>
            `;
            
            const isSelected = selectedFilters[categoria.nome]?.includes(subtag);
            if (isSelected) {
                filterBtn.classList.add('active');
            }
            
            filterBtn.onclick = () => {
                const isActive = filterBtn.classList.contains('active');
                filterBtn.classList.toggle('active');
                
                if (subtag === "Todos") {
                    if (!isActive) {
                        toggleAllFilter(categoria.nome, true);
                    } else {
                        toggleAllFilter(categoria.nome, false);
                    }
                } else {
                    if (selectedFilters[categoria.nome]?.includes("Todos")) {
                        toggleAllFilter(categoria.nome, false);
                    }
                    toggleFilter(categoria.nome, subtag, !isActive);
                }
            };
            
            buttonsContainer.appendChild(filterBtn);
            filterBtn.style.animation = 'none';
            void filterBtn.offsetWidth;
            filterBtn.style.animation = '';
        });
        
        content.appendChild(buttonsContainer);
        
        header.onclick = () => {
            const isActive = section.classList.contains('active');

            if (isActive) {
                content.style.maxHeight = content.scrollHeight + "px";
                void content.offsetHeight;
                requestAnimationFrame(() => {
                    content.style.maxHeight = "0";
                    content.style.paddingTop = "0";
                });
                
                setTimeout(() => {
                    section.classList.remove('active');
                    content.classList.remove('active');
                }, 300);
            } else {
                section.classList.add('active');
                content.classList.add('active');
                
                content.style.maxHeight = "0";
                void content.offsetHeight;
                
                requestAnimationFrame(() => {
                    content.style.maxHeight = content.scrollHeight + "px";
                    content.style.paddingTop = "10px";
                });
            }
        };
        
        section.appendChild(header);
        section.appendChild(content);
        
        section.classList.add('is-out');
        const countDiv = document.getElementById('productsCount');
        if (countDiv) {
            filtersContainer.insertBefore(section, countDiv);
        } else {
            filtersContainer.appendChild(section);
        }
        
        setTimeout(() => {
            requestAnimationFrame(() => {
                section.classList.remove('is-out');
            });
        }, sectionIndex * 80);
    });

    if (window.innerWidth <= 1024) {
        const existingCloseBtn = filtersContainer.querySelector('.close-filters-btn');
        if (existingCloseBtn) {
            existingCloseBtn.remove();
        }
        
        const closeBtn = document.createElement('button');
        closeBtn.className = 'close-filters-btn';
        closeBtn.innerHTML = '×';
        closeBtn.onclick = () => {
            filtersContainer.classList.remove('active');
        };
        filtersContainer.insertBefore(closeBtn, filtersContainer.firstChild);
    }
}

// ================= FUNÇÕES DE FILTRO (ATUALIZADAS COM "All") =================
function toggleAllFilter(tagNome, checked) {
    // Primeiro, limpa todas as seleções desta tag
    if (selectedFilters[tagNome]) {
        delete selectedFilters[tagNome];
    }
    
    // Atualiza todos os botões desta seção
    const allButtons = document.querySelectorAll(`.filter-btn[data-tag="${tagNome}"]`);
    allButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.style.transform = 'translateX(-4px)';
        setTimeout(() => {
            btn.style.transform = '';
        }, 300);
    });
    
    // Se "All" está sendo selecionado
    if (checked) {
        selectedFilters[tagNome] = ["Todos"];
        
        // Marca apenas o botão "All" como ativo
        const allBtn = document.querySelector(`.filter-btn[data-tag="${tagNome}"][data-subtag="Todos"]`);
        if (allBtn) {
            allBtn.classList.add('active');
            allBtn.style.transform = 'translateX(8px) scale(1.05)';
            setTimeout(() => {
                allBtn.style.transform = '';
            }, 300);
        }
    }
    
    // Delay pequeno para dar tempo da animação
    setTimeout(() => {
        renderImages();
        renderSelectedFilters();
        atualizarContadorProdutos();
    }, 150);
}

function toggleFilter(tagNome, subtagNome, checked) {
    // Adiciona um efeito visual de feedback
    const filterBtn = document.querySelector(`.filter-btn[data-tag="${tagNome}"][data-subtag="${subtagNome}"]`);
    if (filterBtn) {
        filterBtn.style.transform = checked ? 'translateX(8px) scale(1.05)' : 'translateX(0) scale(1)';
        setTimeout(() => {
            filterBtn.style.transform = '';
        }, 300);
    }
    
    // Se já tem "All" selecionado, remove-o primeiro
    if (selectedFilters[tagNome]?.includes("Todos")) {
        const allBtn = document.querySelector(`.filter-btn[data-tag="${tagNome}"][data-subtag="Todos"]`);
        if (allBtn) {
            allBtn.classList.remove('active');
        }
        selectedFilters[tagNome] = selectedFilters[tagNome].filter(s => s !== "Todos");
    }
    
    if (checked) {
        selectedFilters[tagNome] ??= [];
        if (!selectedFilters[tagNome].includes(subtagNome)) {
            selectedFilters[tagNome].push(subtagNome);
        }
    } else {
        if (selectedFilters[tagNome]) {
            selectedFilters[tagNome] = selectedFilters[tagNome].filter(s => s !== subtagNome);
            if (selectedFilters[tagNome].length === 0) delete selectedFilters[tagNome];
        }
    }
    
    // Delay pequeno para dar tempo da animação
    setTimeout(() => {
        renderImages();
        renderSelectedFilters();
        atualizarContadorProdutos();
    }, 150);
}

// ================= RENDER IMAGENS (ATUALIZADA PARA "All") =================
// pesquisa por nome (sem acentos e sem maiúsculas)
function normalizar(t) {
    return String(t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

function renderImages() {
    const termo = normalizar(document.getElementById('pesquisaCatalogo')?.value).trim();
    const base = termo ? produtos.filter(p => normalizar(p.nome).includes(termo)) : produtos;
    currentImages = Object.keys(selectedFilters).length === 0
        ? base
        : base.filter(produto => {
            return Object.entries(selectedFilters).every(([tag, subtags]) => {
                if (!produto.tags.includes(tag)) return false;
                
                // Se "All" está selecionado, aceita qualquer produto com esta tag
                if (subtags.includes("Todos")) return true;
                
                if (subtags.length > 0) {
                    const subtagsDoProduto = produto.subtags?.[tag] ?? [];
                    return subtags.some(subtag => subtagsDoProduto.includes(subtag));
                }
                return true;
            });
        });
    renderGallery();
}

// ================= RENDER GALLERY =================
/*function renderGallery() {
    gallery.innerHTML = '';
    
    if (currentImages.length === 0) {
        gallery.innerHTML = `
            <div class="no-results">
                <p>Nenhum produto encontrado com os filtros atuais.</p>
                <button onclick="limparTodosFiltros()" class="clear-filters-btn">
                    Limpar Filtros
                </button>
            </div>
        `;
        return;
    }
    
    currentImages.forEach((produto, index) => {
        const productCard = document.createElement('div');
        productCard.className = 'product-card';
        productCard.style.opacity = '0';
        productCard.style.transform = 'translateY(20px)';
        productCard.innerHTML = `
            <img src="${esc(produto.miniatura || produto.imagem)}" alt="${esc(produto.nome)}" loading="${index < 8 ? 'eager' : 'lazy'}" decoding="async">
            <div class="product-info">
                <h4>${esc(produto.nome)}</h4>
            </div>
        `;
        const img = productCard.querySelector('img');
        img.addEventListener('error', () => { img.src = IMAGEM_EM_FALTA; }, { once: true });
        img.addEventListener('click', () => openLightbox(index));
        gallery.appendChild(productCard);
        
        // Anima a entrada dos cards
        setTimeout(() => {
            productCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            productCard.style.opacity = '1';
            productCard.style.transform = 'translateY(0)';
        }, Math.min(index, 12) * 50);
    });
}*/
const POR_PAGINA = 24;
let mostrados = 0;

function renderGallery() {
    gallery.innerHTML = '';
    mostrados = 0;

    if (currentImages.length === 0) {
        gallery.innerHTML = `
            <div class="no-results">
                <p>Nenhum produto encontrado com os filtros atuais.</p>
                <button onclick="limparTodosFiltros()" class="clear-filters-btn">
                    Limpar Filtros
                </button>
            </div>
        `;
        return;
    }

    mostrarMais();
}

// Mostra os próximos produtos (24 de cada vez)
function mostrarMais() {
    gallery.querySelector('.ver-mais-wrap')?.remove();

    const inicio = mostrados;
    const fim = Math.min(currentImages.length, mostrados + POR_PAGINA);

    for (let index = inicio; index < fim; index++) {
        const produto = currentImages[index];
        const productCard = document.createElement('div');
        productCard.className = 'product-card';
        productCard.style.opacity = '0';
        productCard.style.transform = 'translateY(24px) scale(0.97)';
        productCard.innerHTML = `
            <img src="${esc(produto.miniatura || produto.imagem)}" alt="${esc(produto.nome)}" loading="${index < 8 ? 'eager' : 'lazy'}" decoding="async" tabindex="0" role="button" aria-label="Ver imagem: ${esc(produto.nome)}">
            <div class="product-info">
                <h4>${esc(produto.nome)}</h4>
            </div>
        `;
        const img = productCard.querySelector('img');
        img.addEventListener('error', () => { img.src = IMAGEM_EM_FALTA; }, { once: true });
        img.addEventListener('click', () => openLightbox(index));
        img.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(index);
            }
        });
        gallery.appendChild(productCard);

        const ordem = index - inicio;
        setTimeout(() => {
            productCard.style.transition = 'opacity 0.4s ease, transform 0.4s cubic-bezier(0.2, 0, 0.2, 1)';
            productCard.style.opacity = '1';
            productCard.style.transform = 'translateY(0) scale(1)';
        }, Math.min(ordem, 12) * 60);
    }

    mostrados = fim;

    const restantes = currentImages.length - mostrados;
    if (restantes > 0) {
        const wrap = document.createElement('div');
        wrap.className = 'ver-mais-wrap';
        wrap.innerHTML = `
            <button type="button" class="ver-mais-btn">Ver mais produtos</button>
            <span class="ver-mais-info">A mostrar ${mostrados} de ${currentImages.length}</span>
        `;
        wrap.querySelector('button').addEventListener('click', mostrarMais);
        gallery.appendChild(wrap);
    }
}

// ================= RENDER SELECTED FILTERS (ATUALIZADA PARA "All") =================
function renderSelectedFilters() {
    if (!selectedFiltersDiv) return;
    selectedFiltersDiv.innerHTML = '';
    
    let totalFiltros = 0;
    for (const tagNome in selectedFilters) {
        selectedFilters[tagNome].forEach(subtag => {
            const filterChip = document.createElement('div');
            filterChip.className = 'selected-filter-chip';
            filterChip.style.opacity = '0';
            filterChip.style.transform = 'scale(0.8)';
            
            // Mostrar "All" de forma especial
            const displayName = subtag === "Todos" ? `${tagNome} (Todos)` : `${tagNome}: ${subtag}`;
            filterChip.innerHTML = `
                ${esc(displayName)}
                <span class="remove-filter" data-tag="${esc(tagNome)}" data-subtag="${esc(subtag)}">×</span>
            `;
            
            filterChip.querySelector('.remove-filter').onclick = e => {
                e.stopPropagation();
                const tag = e.target.dataset.tag;
                const subtag = e.target.dataset.subtag;
                
                // Adiciona efeito visual ao remover
                e.target.parentElement.style.transform = 'scale(0.8)';
                e.target.parentElement.style.opacity = '0.5';
                
                // Encontra o botão correspondente e remove a classe 'active'
                const filterBtn = document.querySelector(`.filter-btn[data-tag="${tag}"][data-subtag="${subtag}"]`);
                if (filterBtn) {
                    filterBtn.classList.remove('active');
                    filterBtn.style.transform = 'translateX(-4px)';
                    setTimeout(() => {
                        filterBtn.style.transform = '';
                    }, 300);
                }
                
                setTimeout(() => {
                    if (subtag === "Todos") {
                        toggleAllFilter(tag, false);
                    } else {
                        toggleFilter(tag, subtag, false);
                    }
                }, 200);
            };
            
            selectedFiltersDiv.appendChild(filterChip);
            
            // Anima a entrada dos filtros selecionados
            setTimeout(() => {
                filterChip.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                filterChip.style.opacity = '1';
                filterChip.style.transform = 'scale(1)';
            }, totalFiltros * 100);
            
            totalFiltros++;
        });
    }
    
    if (totalFiltros > 0) {
        selectedFiltersDiv.style.display = 'flex';
        if (clearFiltersBtn) {
            clearFiltersBtn.style.display = 'inline-block';
            clearFiltersBtn.style.opacity = '0';
            clearFiltersBtn.style.transform = 'translateY(10px)';
            
            setTimeout(() => {
                clearFiltersBtn.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                clearFiltersBtn.style.opacity = '1';
                clearFiltersBtn.style.transform = 'translateY(0)';
            }, 300);
        }
    } else {
        selectedFiltersDiv.style.display = 'none';
        if (clearFiltersBtn) clearFiltersBtn.style.display = 'none';
    }
}

// ================= LIMPAR TODOS OS FILTROS (ATUALIZADA) =================
function limparTodosFiltros() {
    // Animação suave ao limpar todos
    const activeButtons = document.querySelectorAll('.filter-btn.active');
    const activeChips = document.querySelectorAll('.selected-filter-chip');
    
    // Anima a remoção dos botões ativos
    activeButtons.forEach((btn, index) => {
        setTimeout(() => {
            btn.style.transform = 'translateX(-8px) scale(0.95)';
            btn.style.opacity = '0.5';
            setTimeout(() => {
                btn.classList.remove('active');
                btn.style.transform = '';
                btn.style.opacity = '';
            }, 200);
        }, Math.min(index, 12) * 50);
    });
    
    // Anima a remoção dos chips
    activeChips.forEach((chip, index) => {
        setTimeout(() => {
            chip.style.transform = 'scale(0.8)';
            chip.style.opacity = '0';
        }, Math.min(index, 12) * 50);
    });
    
    // Aguarda as animações terminarem antes de limpar
    setTimeout(() => {
        selectedFilters = {};
        renderImages();
        renderSelectedFilters();
        atualizarContadorProdutos();
    }, Math.max(activeButtons.length, activeChips.length) * 50 + 200);
}

// ================= ATUALIZAR CONTADOR =================
function atualizarContadorProdutos() {
    if (productsCount) {
        // Animação suave no contador
        productsCount.style.transform = 'scale(0.95)';
        productsCount.style.opacity = '0.7';
        
        setTimeout(() => {
            productsCount.textContent = `${currentImages.length} produto${currentImages.length !== 1 ? 's' : ''} encontrado${currentImages.length !== 1 ? 's' : ''}`;
            productsCount.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
            productsCount.style.transform = 'scale(1)';
            productsCount.style.opacity = '1';
        }, 150);
    }
}

// ================= LIGHTBOX =================
const lightbox = document.getElementById('lightbox');
const lightboxImg = lightbox?.querySelector('.lightbox-img');
const lightboxTitle = lightbox?.querySelector('.lightbox-title');
const lightboxClose = lightbox?.querySelector('.lightbox-close');
const lightboxPrev = lightbox?.querySelector('.lightbox-prev');
const lightboxNext = lightbox?.querySelector('.lightbox-next');

// ================= SWIPE MOBILE =================
let touchStartX = 0;
let touchEndX = 0;

lightbox?.addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].screenX;
}, { passive: true });

lightbox?.addEventListener('touchend', e => {
    touchEndX = e.changedTouches[0].screenX;
    const diff = touchStartX - touchEndX;

    if (Math.abs(diff) > 50) { // mínimo de 50px para contar como swipe
        if (diff > 0) {
            changeImage('next');
        } else {
            changeImage('prev');
        }
    }
}, { passive: true });

/*function openLightbox(index) {
    currentIndex = index;
    const img = currentImages[currentIndex];

    lightbox.style.display = 'flex';

    // força reflow para ativar transição
    requestAnimationFrame(() => {
        lightbox.classList.add('show');
    });

    lightboxImg.src = img.imagem;
    lightboxTitle.textContent = img.nome;
}*/

function openLightbox(index) {
    currentIndex = index;
    const img = currentImages[currentIndex];

    lightbox.style.display = 'flex';

    requestAnimationFrame(() => {
        lightbox.classList.add('show');
    });

    lightboxImg.src = img.imagem;
    lightboxTitle.textContent = img.nome;

    preloadNeighbors(); // 🔥 IMPORTANTE
}

function closeLightbox() {
    lightbox.classList.remove('show');

    setTimeout(() => {
        lightbox.style.display = 'none';
    }, 350);
}

function preloadImage(src) {
    const img = new Image();
    img.src = src;
}

function preloadNeighbors() {
    if (!currentImages.length) return;

    const next = (currentIndex + 1) % currentImages.length;
    const prev = (currentIndex - 1 + currentImages.length + currentImages.length) % currentImages.length;

    preloadImage(currentImages[next].imagem);
    preloadImage(currentImages[prev].imagem);
}

/*function changeImage(direction) {
    const nextIndex =
        direction === 'next'
            ? (currentIndex + 1) % currentImages.length
            : (currentIndex - 1 + currentImages.length) % currentImages.length;

    const imgData = currentImages[nextIndex];

    // inicia fade out
    lightboxImg.classList.add('hide');
    lightboxTitle.style.opacity = '0';

    setTimeout(() => {
        currentIndex = nextIndex;

        lightboxImg.src = imgData.imagem;
        lightboxTitle.textContent = imgData.nome;

        // garante reflow para animar suavemente
        requestAnimationFrame(() => {
            lightboxImg.classList.remove('hide');
            lightboxTitle.style.opacity = '1';
        });
    }, 180); // mais curto = mais fluido
}
*/

/*function changeImage(direction) {
    if (!currentImages.length) return;

    const nextIndex =
        direction === 'next'
            ? (currentIndex + 1) % currentImages.length
            : (currentIndex - 1 + currentImages.length) % currentImages.length;

    const nextData = currentImages[nextIndex];

    // Fade out
    lightboxImg.classList.add('is-out');
    lightboxTitle.classList.add('is-out');

    setTimeout(() => {
        currentIndex = nextIndex;
        lightboxImg.src = nextData.imagem;
        lightboxTitle.textContent = nextData.nome;

        // Força reflow
        void lightboxImg.offsetWidth;

        // Fade in
        lightboxImg.classList.remove('is-out');
        lightboxTitle.classList.remove('is-out');

        preloadNeighbors();
    }, 250); // ligeiramente maior que a transição de 0.22s
}*/

function changeImage(direction) {
    if (!currentImages.length) return;

    const nextIndex =
        direction === 'next'
            ? (currentIndex + 1) % currentImages.length
            : (currentIndex - 1 + currentImages.length) % currentImages.length;

    const nextData = currentImages[nextIndex];
    const isMobile = window.innerWidth <= 600;

    if (isMobile) {
        // Slide out
        const outClass = direction === 'next' ? 'is-out-next' : 'is-out-prev';
        const inClass  = direction === 'next' ? 'is-in-next'  : 'is-in-prev';

        lightboxImg.classList.add(outClass);
        lightboxTitle.classList.add('is-out');

        setTimeout(() => {
            currentIndex = nextIndex;

            // Posiciona a nova imagem no lado oposto antes de mostrar
            lightboxImg.classList.remove(outClass);
            lightboxImg.classList.add(inClass);
            lightboxImg.style.opacity = '0';

            lightboxImg.src = nextData.imagem;
            lightboxTitle.textContent = nextData.nome;
            lightboxTitle.classList.remove('is-out');

            const doSlideIn = () => {
                lightboxImg.style.opacity = '';
                void lightboxImg.offsetWidth;
                lightboxImg.classList.remove(inClass);
            };

            lightboxImg.onload = doSlideIn;
            if (lightboxImg.complete) doSlideIn();

            preloadNeighbors();
        }, 380);

    } else {
        // Fade (desktop)
        lightboxImg.classList.add('is-out');
        lightboxTitle.classList.add('is-out');

        setTimeout(() => {
            currentIndex = nextIndex;

            lightboxImg.style.opacity = '0';
            lightboxImg.classList.remove('is-out');

            lightboxImg.src = nextData.imagem;
            lightboxTitle.textContent = nextData.nome;
            lightboxTitle.classList.remove('is-out');

            lightboxImg.onload = () => {
                lightboxImg.style.opacity = '';
            };

            if (lightboxImg.complete) {
                lightboxImg.style.opacity = '';
            }

            preloadNeighbors();
        }, 420);
    }
}

function showPrev() {
    changeImage('prev');
}

function showNext() {
    changeImage('next');
}

lightboxClose?.addEventListener('click', closeLightbox);
lightboxPrev?.addEventListener('click', showPrev);
lightboxNext?.addEventListener('click', showNext);
lightbox?.addEventListener('click', e => { 
    if(e.target === lightbox) closeLightbox(); 
});

// Fechar sidebar mobile ao clicar fora
document.addEventListener('click', e => {
    if(window.innerWidth <= 1024){
        if(filtersContainer.classList.contains('active') &&
           !filtersContainer.contains(e.target) &&
           e.target !== filterToggleBtn){
               // Animação suave ao fechar
               filtersContainer.style.transform = 'translateX(-100%)';
               filtersContainer.style.opacity = '0';
               
               setTimeout(() => {
                   filtersContainer.classList.remove('active');
                   filtersContainer.style.transform = '';
                   filtersContainer.style.opacity = '';
               }, 400);
           }
    }
});




/*async function trocarSecao(novaSecao) {
    const main = document.querySelector('.catalogo-section');
    if (!main || main.dataset.secao === novaSecao) return;

    const gallery = document.getElementById('gallery');

    // marca UI ativa
    main.dataset.secao = novaSecao;

    document.querySelectorAll('.switch-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.secao === novaSecao);
    });

    // 🔥 FADE OUT
    gallery.classList.add('is-out');

    // espera animação
    await new Promise(r => setTimeout(r, 300));

    // reset estado
    selectedFilters = {};
    produtos = [];
    currentImages = [];
    gallery.innerHTML = '';
    filtersContainer.querySelectorAll('.filter-section').forEach(s => s.remove());

    // atualiza URL
    history.pushState({ secao: novaSecao }, '', `/catalogo/${novaSecao}`);
    document.title = (novaSecao === 'brindes' ? 'Brindes' : 'Artes Gráficas') + ' - Catálogo - Tipografia Freitas';

    // carrega novos produtos
    await carregarProdutos();

    // 🔥 FADE IN
    requestAnimationFrame(() => {
        gallery.classList.remove('is-out');
        gallery.classList.add('is-in');

        setTimeout(() => {
            gallery.classList.remove('is-in');
        }, 350);
    });
}*/

async function trocarSecao(novaSecao) {
    const main = document.querySelector('.catalogo-section');
    if (!main || main.dataset.secao === novaSecao) return;

    // Fade out
    filtersContainer.querySelectorAll('.filter-section').forEach(s => s.classList.add('is-out'));
    if (productsCount) productsCount.classList.add('is-out');
    gallery.classList.add('is-out');

    // Espera o fade out terminar antes de tocar no DOM
    await new Promise(r => setTimeout(r, 300));

    // Agora sim, remove
    main.dataset.secao = novaSecao;
    selectedFilters = {};
    produtos = [];
    currentImages = [];
    gallery.innerHTML = '';
    filtersContainer.querySelectorAll('.filter-section').forEach(s => s.remove());
    if (productsCount) productsCount.remove();

    document.querySelectorAll('.switch-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.secao === novaSecao);
    });

    history.pushState({ secao: novaSecao }, '', `/catalogo/${novaSecao}`);
    document.title = (novaSecao === 'brindes' ? 'Brindes' : 'Artes Gráficas') + ' - Catálogo - Tipografia Freitas';

    await carregarProdutos();

    requestAnimationFrame(() => {
        gallery.classList.remove('is-out');
        gallery.classList.add('is-in');
        setTimeout(() => gallery.classList.remove('is-in'), 350);
    });
}
// ================= INIT SIMPLES =================
document.addEventListener('DOMContentLoaded', function() {
    console.log('Catálogo iniciado - SEM verificação automática');
    
    // Apenas carregar uma vez
    carregarProdutos();
    
    document.querySelectorAll('.switch-btn').forEach(btn => {
        btn.addEventListener('click', () => trocarSecao(btn.dataset.secao));
    });
    
    window.addEventListener('popstate', (e) => {
        const secao = e.state?.secao ?? (location.pathname.includes('brindes') ? 'brindes' : 'artes-graficas');
        trocarSecao(secao);
    });
    
    // Removi todos os setInterval e eventos de verificação automática
    // O catálogo só atualiza quando a página é recarregada
});


// ================= TECLADO NO LIGHTBOX =================
document.addEventListener('keydown', e => {
    if (!lightbox || !lightbox.classList.contains('show')) return;
    if (e.key === 'Escape') closeLightbox();
    else if (e.key === 'ArrowRight') changeImage('next');
    else if (e.key === 'ArrowLeft') changeImage('prev');
});


// ================= PESQUISA =================
(function () {
    const campo = document.getElementById('pesquisaCatalogo');
    if (!campo) return;
    let t;
    campo.addEventListener('input', () => {
        clearTimeout(t);
        t = setTimeout(() => {
            renderImages();
            if (typeof atualizarContadorProdutos === 'function' && document.getElementById('productsCount')) {
                atualizarContadorProdutos();
            }
        }, 150);
    });
})();

// ================= PEDIR ORÇAMENTO (no lightbox) =================
(function () {
    const titulo = document.querySelector('.lightbox-title');
    const link = document.querySelector('.lightbox-orcamento');
    if (!titulo || !link) return;

    function atualizar() {
        const nome = titulo.textContent.trim();
        const seccao = document.querySelector('.catalogo-section')?.dataset.secao === 'brindes' ? 'Brindes' : 'Artes Gráficas';
        const assunto = `Pedido de orçamento: ${nome}`;
        const corpo = `Olá,\n\nGostaria de pedir um orçamento para o produto "${nome}" (${seccao}) que vi no vosso catálogo.\n\nQuantidade:\nPrazo pretendido:\nOutros detalhes:\n\nObrigado.`;
        link.href = `mailto:geral@tipografiafreitas.com?subject=${encodeURIComponent(assunto)}&body=${encodeURIComponent(corpo)}`;
    }

    new MutationObserver(atualizar).observe(titulo, { childList: true, characterData: true, subtree: true });
    atualizar();
})();
