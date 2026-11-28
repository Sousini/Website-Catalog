/* =====================================================================
   PAINEL DE ADMINISTRAÇÃO
   ===================================================================== */

// ---------------- Segurança: token CSRF em todos os POST ----------------
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

async function pedir(url, opcoes = {}) {
    const metodo = (opcoes.method || 'GET').toUpperCase();
    const headers = new Headers(opcoes.headers || {});
    headers.set('X-Requested-With', 'XMLHttpRequest');
    if (metodo !== 'GET') headers.set('X-CSRF-Token', CSRF);

    const sep = url.includes('?') ? '&' : '?';
    const res = await fetch(metodo === 'GET' ? `${url}${sep}_=${Date.now()}` : url, {
        ...opcoes, headers, cache: 'no-store', credentials: 'same-origin'
    });

    const texto = await res.text();
    try {
        return JSON.parse(texto);
    } catch (_) {
        console.error('Resposta inválida de', url, texto);
        if (res.status === 413) throw new Error('A imagem é demasiado grande para o servidor.');
        if (res.redirected || texto.includes('Login Administração')) throw new Error('A sessão expirou. Volta a entrar.');
        throw new Error('Erro no servidor. Tenta de novo.');
    }
}

function enviar(url, dados) {
    const corpo = dados instanceof FormData ? dados : new URLSearchParams(dados);
    return pedir(url, { method: 'POST', body: corpo });
}

// ---------------- Utilitários ----------------
function esc(t) {
    return String(t ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

function normalizar(t) {
    return String(t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
}

function toast(texto, tipo = 'info') {
    const el = document.getElementById('toast');
    el.textContent = texto;
    el.className = `toast ${tipo} show`;
    clearTimeout(el._t);
    el._t = setTimeout(() => el.classList.remove('show'), 3500);
}

const $ = id => document.getElementById(id);
const NOME_SECAO = { 'artes-graficas': 'Artes Gráficas', 'brindes': 'Brindes' };

const IMAGEM_MAX_MB = 20;
function validarImagem(file) {
    if (!file) return 'Escolhe uma imagem.';
    const nome = (file.name || '').toLowerCase();
    if (/\.hei[cf]$/.test(nome) || /heic|heif/.test(file.type)) {
        return 'Fotos HEIC (iPhone) não são suportadas. Envia em JPG (no iPhone: Definições → Câmara → Formatos → "Mais compatível").';
    }
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return 'Formato não suportado. Usa JPG, PNG ou WebP.';
    if (file.size > IMAGEM_MAX_MB * 1024 * 1024) {
        return `A imagem tem ${(file.size / 1048576).toFixed(1)} MB. O máximo é ${IMAGEM_MAX_MB} MB.`;
    }
    return null;
}

function aCarregar(botao, texto) {
    const original = botao.innerHTML;
    botao.disabled = true;
    botao.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${texto}`;
    return () => { botao.disabled = false; botao.innerHTML = original; };
}

// ---------------- Dados ----------------
let tags = [];
let subtags = [];
let produtos = [];

async function carregarTagsSubtags() {
    const [t, st] = await Promise.all([pedir('/api/tag/get_tags.php'), pedir('/api/subtag/get_subtags.php')]);
    tags = exigirLista(t);
    subtags = exigirLista(st);
    preencherSelectsPai();
    renderChipsNovo();
    renderTagsTab();
}

function exigirLista(r) {
    if (Array.isArray(r)) return r;
    const msg = r && (r.error || r.message);
    if (msg && /autorizado|expirad/i.test(msg)) {
        toast('A sessão expirou. A abrir o login...', 'error');
        setTimeout(() => { location.href = '/gestao/login'; }, 1500);
    }
    throw new Error(msg || 'Erro ao carregar dados.');
}

async function carregarProdutos() {
    produtos = exigirLista(await pedir('/api/produto/get_todos_produtos.php'));
    renderGaleria();
}

async function carregarEstatisticas() {
    try {
        const s = await pedir('/api/produto/get_produtos_stats.php');
        $('totalProdutos').textContent = s.produtos;
        $('totalProdutosArtesGraficas').textContent = s.artes;
        $('totalProdutosBrindes').textContent = s.brindes;
        $('totalTags').textContent = s.tags;
        $('totalSubtags').textContent = s.subtags;
    } catch (e) { console.error(e); }
}

// ---------------- Chips de tags / subtags (usado no Adicionar e no Editar) ----------------
function renderChips(contTags, contSubs, selTags, selSubs, aoMudar) {
    contTags.innerHTML = '';
    if (!tags.length) contTags.innerHTML = '<span class="vazio-chips">Ainda não há tags. Cria uma abaixo ou no separador Tags.</span>';
    tags.forEach(t => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'chip' + (selTags.has(t.id) ? ' on' : '');
        b.textContent = t.nome;
        b.setAttribute('aria-pressed', selTags.has(t.id));
        b.onclick = () => {
            if (selTags.has(t.id)) {
                selTags.delete(t.id);
                subtags.filter(s => s.tag_id === t.id).forEach(s => selSubs.delete(s.id));
            } else {
                selTags.add(t.id);
            }
            aoMudar();
        };
        contTags.appendChild(b);
    });

    contSubs.innerHTML = '';
    let algum = false;
    tags.forEach(t => {
        if (!selTags.has(t.id)) return;
        const lista = subtags.filter(s => s.tag_id === t.id);
        if (!lista.length) return;
        algum = true;
        const g = document.createElement('span');
        g.className = 'grupo';
        g.textContent = t.nome;
        contSubs.appendChild(g);
        lista.forEach(s => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'chip' + (selSubs.has(s.id) ? ' on' : '');
            b.textContent = s.nome;
            b.setAttribute('aria-pressed', selSubs.has(s.id));
            b.onclick = () => {
                selSubs.has(s.id) ? selSubs.delete(s.id) : selSubs.add(s.id);
                aoMudar();
            };
            contSubs.appendChild(b);
        });
    });
    if (!algum) contSubs.innerHTML = '<span class="vazio-chips">Escolhe uma tag para ver as subtags.</span>';
}

function preencherSelectsPai() {
    ['paiSubtagRapida', 'paiNovaSubtag'].forEach(id => {
        const sel = $(id);
        const atual = sel.value;
        sel.innerHTML = '<option value="">Tag pai…</option>' +
            tags.map(t => `<option value="${t.id}">${esc(t.nome)}</option>`).join('');
        if (tags.some(t => String(t.id) === atual)) sel.value = atual;
    });
}

// =====================================================================
//  SEPARADORES E MENU
// =====================================================================
function abrirSeparador(nome) {
    document.querySelectorAll('.tab-btn').forEach(b => {
        const ativo = b.dataset.tab === nome;
        b.classList.toggle('active', ativo);
        b.setAttribute('aria-selected', ativo);
    });
    document.querySelectorAll('.tab-content').forEach(c => c.classList.toggle('active', c.id === `tab-${nome}`));
    history.replaceState(null, '', `#${nome}`);
}

document.querySelectorAll('.tab-btn').forEach(b => b.addEventListener('click', () => abrirSeparador(b.dataset.tab)));

$('adminMenuBtn').addEventListener('click', () => {
    const nav = $('adminNav');
    const aberto = nav.classList.toggle('aberto');
    $('adminMenuBtn').setAttribute('aria-expanded', aberto);
});

// =====================================================================
//  ADICIONAR PRODUTO
// =====================================================================
const novoTags = new Set();
const novoSubs = new Set();
let novoAEnviar = false;

function renderChipsNovo() {
    // tirar seleções de tags/subtags que entretanto foram apagadas
    [...novoTags].forEach(id => { if (!tags.some(t => t.id === id)) novoTags.delete(id); });
    [...novoSubs].forEach(id => { if (!subtags.some(s => s.id === id)) novoSubs.delete(id); });
    renderChips($('tagsNovo'), $('subtagsNovo'), novoTags, novoSubs, renderChipsNovo);
}

function mostrarImagemNova(file) {
    const zona = $('dropzone');
    const img = zona.querySelector('.dropzone-img');
    if (!file) {
        zona.classList.remove('tem-imagem');
        img.hidden = true;
        img.removeAttribute('src');
        $('trocarImagemNovo').hidden = true;
        return;
    }
    const leitor = new FileReader();
    leitor.onload = e => {
        img.src = e.target.result;
        img.hidden = false;
        zona.classList.add('tem-imagem');
        $('trocarImagemNovo').hidden = false;
    };
    leitor.readAsDataURL(file);
}

$('imagemProduto').addEventListener('change', function () {
    const file = this.files[0];
    const erro = file && validarImagem(file);
    if (erro) {
        toast(erro, 'error');
        this.value = '';
        mostrarImagemNova(null);
        return;
    }
    mostrarImagemNova(file);
});

$('trocarImagemNovo').addEventListener('click', () => $('imagemProduto').click());

// arrastar e largar
(function () {
    const zona = $('dropzone');
    ['dragenter', 'dragover'].forEach(ev => zona.addEventListener(ev, e => { e.preventDefault(); zona.classList.add('arrastar'); }));
    ['dragleave', 'drop'].forEach(ev => zona.addEventListener(ev, e => { e.preventDefault(); zona.classList.remove('arrastar'); }));
    zona.addEventListener('drop', e => {
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const erro = validarImagem(file);
        if (erro) return toast(erro, 'error');
        const dt = new DataTransfer();
        dt.items.add(file);
        $('imagemProduto').files = dt.files;
        mostrarImagemNova(file);
    });
})();

function limparNovo() {
    $('formProduto').reset();
    novoTags.clear();
    novoSubs.clear();
    mostrarImagemNova(null);
    renderChipsNovo();
}

$('resetForm').addEventListener('click', limparNovo);

$('formProduto').addEventListener('submit', async e => {
    e.preventDefault();
    if (novoAEnviar) return;

    const nome = $('nomeProduto').value.trim();
    const secao = document.querySelector('input[name="secaoNovo"]:checked')?.value;
    const imagem = $('imagemProduto').files[0];

    if (!nome) { $('nomeProduto').focus(); return toast('Escreve o nome do produto.', 'error'); }
    if (!secao) return toast('Escolhe a secção.', 'error');
    const erro = validarImagem(imagem);
    if (erro) return toast(erro, 'error');

    const fd = new FormData();
    fd.append('nome', nome);
    fd.append('secao', secao);
    fd.append('imagem', imagem);
    novoTags.forEach(id => fd.append('tags[]', id));
    subtags.filter(s => novoSubs.has(s.id) && novoTags.has(s.tag_id)).forEach(s => fd.append('subtags[]', s.id));

    novoAEnviar = true;
    const repor = aCarregar($('submitProduto'), 'A enviar...');
    try {
        const r = await enviar('/api/produto/adicionar_produto.php', fd);
        if (!r.success) throw new Error(r.message || 'Erro ao adicionar o produto.');
        toast(`“${nome}” adicionado ao catálogo.`, 'success');
        limparNovo();
        $('nomeProduto').focus();
        carregarEstatisticas();
        carregarProdutos();
        carregarTagsSubtags();
    } catch (err) {
        toast(err.message, 'error');
    } finally {
        novoAEnviar = false;
        repor();
    }
});

// criar tag / subtag sem sair do formulário
async function criarTag(input) {
    const nome = input.value.trim();
    if (!nome) { input.focus(); return toast('Escreve o nome da tag.', 'error'); }
    try {
        const r = await enviar('/api/tag/add_tag.php', { nome });
        if (!r.success) throw new Error(r.message);
        input.value = '';
        await carregarTagsSubtags();
        carregarEstatisticas();
        toast(`Tag “${nome}” criada.`, 'success');
        return r.id;
    } catch (err) { toast(err.message || 'Erro ao criar a tag.', 'error'); }
}

async function criarSubtag(input, select) {
    const nome = input.value.trim();
    const tag_id = select.value;
    if (!nome) { input.focus(); return toast('Escreve o nome da subtag.', 'error'); }
    if (!tag_id) { select.focus(); return toast('Escolhe a tag pai.', 'error'); }
    try {
        const r = await enviar('/api/subtag/add_subtag.php', { nome, tag_id });
        if (!r.success) throw new Error(r.message);
        input.value = '';
        await carregarTagsSubtags();
        carregarEstatisticas();
        toast(`Subtag “${nome}” criada.`, 'success');
        return r;
    } catch (err) { toast(err.message || 'Erro ao criar a subtag.', 'error'); }
}

$('addTagRapida').addEventListener('click', async () => {
    const id = await criarTag($('novaTagRapida'));
    if (id) { novoTags.add(Number(id)); renderChipsNovo(); }
});
$('addSubtagRapida').addEventListener('click', async () => {
    const r = await criarSubtag($('novaSubtagRapida'), $('paiSubtagRapida'));
    if (r) { novoTags.add(Number(r.tag_id)); novoSubs.add(Number(r.id)); renderChipsNovo(); }
});
$('novaTagRapida').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); $('addTagRapida').click(); } });
$('novaSubtagRapida').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); $('addSubtagRapida').click(); } });

// =====================================================================
//  PRODUTOS (editar e apagar)
// =====================================================================
let filtroSecao = '';
let modoSelecao = false;
const selecionados = new Set();

function produtosVisiveis() {
    const termo = normalizar($('pesquisarProdutos').value).trim();
    return produtos.filter(p =>
        (!filtroSecao || p.secao === filtroSecao) &&
        (!termo || normalizar(p.nome).includes(termo))
    );
}

function renderGaleria() {
    const gal = $('galeriaProdutos');
    const lista = produtosVisiveis();
    gal.classList.toggle('selecao', modoSelecao);
    gal.innerHTML = '';

    if (!lista.length) {
        gal.innerHTML = `<div class="vazio">${produtos.length ? 'Nenhum produto encontrado.' : 'Ainda não há produtos.'}</div>`;
        return;
    }

    const frag = document.createDocumentFragment();
    lista.forEach(p => {
        const id = String(p.id);
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'cartao' + (selecionados.has(id) ? ' escolhido' : '');
        b.setAttribute('aria-label', modoSelecao ? `Selecionar ${p.nome}` : `Editar ${p.nome}`);
        b.innerHTML = `
            <img src="${esc(p.miniatura || p.imagem)}" alt="" loading="lazy" decoding="async">
            <span class="marca"><i class="fas fa-check"></i></span>
            <span class="cartao-info">
                <span class="cartao-nome">${esc(p.nome)}</span>
                <span class="cartao-secao">${NOME_SECAO[p.secao] || ''}</span>
            </span>`;
        b.addEventListener('click', () => {
            if (modoSelecao) {
                selecionados.has(id) ? selecionados.delete(id) : selecionados.add(id);
                b.classList.toggle('escolhido', selecionados.has(id));
                atualizarBarraSelecao();
            } else {
                abrirEditor(p.id);
            }
        });
        frag.appendChild(b);
    });
    gal.appendChild(frag);
}

function atualizarBarraSelecao() {
    const n = selecionados.size;
    $('barraSelecao').hidden = !modoSelecao;
    $('contagemSelecao').textContent = `${n} selecionado${n !== 1 ? 's' : ''}`;
    $('apagarSelecionados').disabled = n === 0;
}

function definirModoSelecao(ativo) {
    modoSelecao = ativo;
    selecionados.clear();
    $('modoSelecao').classList.toggle('ativo', ativo);
    $('modoSelecao').innerHTML = ativo ? '<i class="fas fa-xmark"></i> Terminar seleção' : '<i class="fas fa-check-square"></i> Selecionar';
    $('dicaProdutos').textContent = ativo
        ? 'Toca nos produtos que queres apagar.'
        : 'Clica num produto para o editar. Para apagar vários, usa “Selecionar”.';
    atualizarBarraSelecao();
    renderGaleria();
}

document.querySelectorAll('.filtro-btn').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('.filtro-btn').forEach(x => x.classList.remove('active'));
    b.classList.add('active');
    filtroSecao = b.dataset.secao;
    renderGaleria();
}));

$('pesquisarProdutos').addEventListener('input', renderGaleria);
$('modoSelecao').addEventListener('click', () => definirModoSelecao(!modoSelecao));
$('cancelarSelecao').addEventListener('click', () => definirModoSelecao(false));

async function apagarProdutos(ids) {
    const n = ids.length;
    const r = await enviar('/api/produto/remove_produto.php', { ids: JSON.stringify(ids) });
    if (!r.success) throw new Error(r.error || r.message || 'Erro ao apagar.');
    toast(`${n} produto${n !== 1 ? 's' : ''} apagado${n !== 1 ? 's' : ''}.`, 'success');
    await carregarProdutos();
    carregarEstatisticas();
    carregarTagsSubtags();
}

$('apagarSelecionados').addEventListener('click', async () => {
    const ids = [...selecionados];
    if (!ids.length) return;
    if (!confirm(`Apagar ${ids.length} produto${ids.length !== 1 ? 's' : ''}? As imagens também são apagadas e não é possível desfazer.`)) return;
    const repor = aCarregar($('apagarSelecionados'), 'A apagar...');
    try {
        await apagarProdutos(ids);
        definirModoSelecao(false);
    } catch (err) {
        toast(err.message, 'error');
    } finally {
        repor();
        atualizarBarraSelecao();
    }
});

// ---------------- Janela de edição ----------------
const editTags = new Set();
const editSubs = new Set();
let editAGuardar = false;

function renderChipsEditar() {
    renderChips($('editTags'), $('editSubtags'), editTags, editSubs, renderChipsEditar);
}

function erroEditar(texto) {
    const el = $('editErro');
    el.textContent = texto || '';
    el.hidden = !texto;
}

async function abrirEditor(id) {
    $('formEditar').reset();
    erroEditar('');
    $('editImagemInfo').textContent = 'Se não escolheres, fica a imagem atual.';
    try {
        const r = await pedir(`/api/produto/get_produto.php?id=${encodeURIComponent(id)}`);
        if (!r.success) throw new Error(r.message || 'Erro ao abrir o produto.');
        const p = r.produto;
        $('editId').value = p.id;
        $('editNome').value = p.nome;
        $('editImagemPreview').src = p.miniatura || p.imagem;
        document.querySelectorAll('input[name="editSecao"]').forEach(x => { x.checked = x.value === p.secao; });
        editTags.clear(); p.tags.forEach(t => editTags.add(Number(t)));
        editSubs.clear(); p.subtags.forEach(s => editSubs.add(Number(s)));
        renderChipsEditar();

        $('editModal').classList.add('open');
        $('editModal').setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setTimeout(() => $('editNome').focus(), 60);
    } catch (err) {
        toast(err.message, 'error');
    }
}

function fecharEditor() {
    $('editModal').classList.remove('open');
    $('editModal').setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

document.querySelectorAll('#editModal [data-fechar]').forEach(el => el.addEventListener('click', fecharEditor));
document.addEventListener('keydown', e => { if (e.key === 'Escape' && $('editModal').classList.contains('open')) fecharEditor(); });

$('editImagem').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const erro = validarImagem(file);
    if (erro) { this.value = ''; return erroEditar(erro); }
    erroEditar('');
    const leitor = new FileReader();
    leitor.onload = e => { $('editImagemPreview').src = e.target.result; };
    leitor.readAsDataURL(file);
    $('editImagemInfo').textContent = `Nova imagem: ${file.name} (${(file.size / 1048576).toFixed(1)} MB)`;
});

$('formEditar').addEventListener('submit', async e => {
    e.preventDefault();
    if (editAGuardar) return;

    const id = $('editId').value;
    const nome = $('editNome').value.trim();
    const secao = document.querySelector('input[name="editSecao"]:checked')?.value;
    const imagem = $('editImagem').files[0];

    if (!nome) return erroEditar('Escreve o nome do produto.');
    if (!secao) return erroEditar('Escolhe a secção.');
    if (imagem) { const er = validarImagem(imagem); if (er) return erroEditar(er); }

    const fd = new FormData();
    fd.append('id', id);
    fd.append('nome', nome);
    fd.append('secao', secao);
    editTags.forEach(t => fd.append('tags[]', t));
    subtags.filter(s => editSubs.has(s.id) && editTags.has(s.tag_id)).forEach(s => fd.append('subtags[]', s.id));
    if (imagem) fd.append('imagem', imagem);

    editAGuardar = true;
    const repor = aCarregar($('editGuardar'), 'A guardar...');
    try {
        const r = await enviar('/api/produto/editar_produto.php', fd);
        if (!r.success) throw new Error(r.message || 'Erro ao guardar.');
        const p = produtos.find(x => String(x.id) === String(id));
        if (p) {
            p.nome = nome;
            p.secao = secao;
            if (r.imagem) p.imagem = r.imagem;
            if (r.miniatura) p.miniatura = r.miniatura;
        }
        renderGaleria();
        fecharEditor();
        toast('Alterações guardadas.', 'success');
        carregarEstatisticas();
        carregarTagsSubtags();
    } catch (err) {
        erroEditar(err.message);
    } finally {
        editAGuardar = false;
        repor();
    }
});

$('editApagar').addEventListener('click', async () => {
    const id = $('editId').value;
    const nome = $('editNome').value.trim() || 'este produto';
    if (!confirm(`Apagar “${nome}”? A imagem também é apagada e não é possível desfazer.`)) return;
    const repor = aCarregar($('editApagar'), 'A apagar...');
    try {
        await apagarProdutos([String(id)]);
        fecharEditor();
    } catch (err) {
        erroEditar(err.message);
    } finally {
        repor();
    }
});

// =====================================================================
//  TAGS E SUBTAGS
// =====================================================================
function textoContador(n) {
    return `<span class="contador${n ? '' : ' zero'}" title="Produtos com esta etiqueta">${n} produto${n !== 1 ? 's' : ''}</span>`;
}

function criarItem({ nome, produtos: n }, aoRenomear, aoApagar) {
    const li = document.createElement('li');
    li.className = 'item';

    function modoVer() {
        li.innerHTML = `
            <span class="item-nome">${esc(nome)}</span>
            ${textoContador(n)}
            <span class="item-acoes">
                <button type="button" class="renomear" aria-label="Mudar o nome de ${esc(nome)}" title="Mudar o nome"><i class="fas fa-pen"></i></button>
                <button type="button" class="apagar" aria-label="Apagar ${esc(nome)}" title="Apagar"><i class="fas fa-trash"></i></button>
            </span>`;
        li.querySelector('.renomear').onclick = modoEditar;
        li.querySelector('.apagar').onclick = aoApagar;
    }

    function modoEditar() {
        li.innerHTML = `
            <input type="text" maxlength="100" value="${esc(nome)}" aria-label="Novo nome">
            <span class="item-acoes">
                <button type="button" class="guardar" aria-label="Guardar" title="Guardar"><i class="fas fa-check"></i></button>
                <button type="button" class="cancelar" aria-label="Cancelar" title="Cancelar"><i class="fas fa-xmark"></i></button>
            </span>`;
        const input = li.querySelector('input');
        input.focus();
        input.select();
        const guardar = async () => {
            const novo = input.value.trim();
            if (!novo || novo === nome) return modoVer();
            const ok = await aoRenomear(novo);
            if (!ok) input.focus();
        };
        li.querySelector('.guardar').onclick = guardar;
        li.querySelector('.cancelar').onclick = modoVer;
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); guardar(); }
            if (e.key === 'Escape') { e.preventDefault(); modoVer(); }
        });
    }

    modoVer();
    return li;
}

async function depoisDeMudarTags(mensagem) {
    toast(mensagem, 'success');
    await carregarTagsSubtags();
    carregarEstatisticas();
}

function renderTagsTab() {
    // ---- Tags ----
    const termoT = normalizar($('pesquisarTags').value).trim();
    const ulT = $('listaTags');
    ulT.innerHTML = '';
    const listaT = tags.filter(t => !termoT || normalizar(t.nome).includes(termoT));
    if (!listaT.length) ulT.innerHTML = `<li class="vazio">${tags.length ? 'Nenhuma tag encontrada.' : 'Ainda não há tags.'}</li>`;

    listaT.forEach(t => {
        const nSubs = subtags.filter(s => s.tag_id === t.id).length;
        ulT.appendChild(criarItem(t,
            async novo => {
                try {
                    const r = await enviar('/api/tag/rename_tag.php', { id: t.id, nome: novo });
                    if (!r.success) throw new Error(r.message);
                    await depoisDeMudarTags(`Tag passou a chamar-se “${novo}”.`);
                    return true;
                } catch (err) { toast(err.message || 'Erro ao mudar o nome.', 'error'); return false; }
            },
            async () => {
                let aviso = `Apagar a tag “${t.nome}”?`;
                if (nSubs) aviso += `\n\nAs ${nSubs} subtag${nSubs !== 1 ? 's' : ''} desta tag também ${nSubs !== 1 ? 'são apagadas' : 'é apagada'}.`;
                if (t.produtos) aviso += `\n\n${t.produtos} produto${t.produtos !== 1 ? 's deixam' : ' deixa'} de ter esta tag (os produtos não são apagados).`;
                if (!confirm(aviso)) return;
                try {
                    const r = await enviar('/api/tag/remove_tag.php', { tag_id: t.id });
                    if (!r.success) throw new Error(r.message);
                    await depoisDeMudarTags(`Tag “${t.nome}” apagada.`);
                } catch (err) { toast(err.message || 'Erro ao apagar a tag.', 'error'); }
            }
        ));
    });

    // ---- Subtags (agrupadas pela tag) ----
    const termoS = normalizar($('pesquisarSubtags').value).trim();
    const cont = $('listaSubtags');
    cont.innerHTML = '';
    let total = 0;
    tags.forEach(t => {
        const lista = subtags.filter(s => s.tag_id === t.id && (!termoS || normalizar(s.nome).includes(termoS)));
        if (!lista.length) return;
        total += lista.length;
        const h = document.createElement('div');
        h.className = 'lista-grupo';
        h.textContent = t.nome;
        cont.appendChild(h);
        const ul = document.createElement('ul');
        ul.className = 'lista';
        lista.forEach(s => {
            ul.appendChild(criarItem(s,
                async novo => {
                    try {
                        const r = await enviar('/api/subtag/rename_subtag.php', { id: s.id, nome: novo });
                        if (!r.success) throw new Error(r.message);
                        await depoisDeMudarTags(`Subtag passou a chamar-se “${novo}”.`);
                        return true;
                    } catch (err) { toast(err.message || 'Erro ao mudar o nome.', 'error'); return false; }
                },
                async () => {
                    let aviso = `Apagar a subtag “${s.nome}” (${t.nome})?`;
                    if (s.produtos) aviso += `\n\n${s.produtos} produto${s.produtos !== 1 ? 's deixam' : ' deixa'} de ter esta subtag (os produtos não são apagados).`;
                    if (!confirm(aviso)) return;
                    try {
                        const r = await enviar('/api/subtag/remove_subtag.php', { id: s.id });
                        if (!r.success) throw new Error(r.message);
                        await depoisDeMudarTags(`Subtag “${s.nome}” apagada.`);
                    } catch (err) { toast(err.message || 'Erro ao apagar a subtag.', 'error'); }
                }
            ));
        });
        cont.appendChild(ul);
    });
    if (!total) cont.innerHTML = `<div class="vazio">${subtags.length ? 'Nenhuma subtag encontrada.' : 'Ainda não há subtags.'}</div>`;
}

$('pesquisarTags').addEventListener('input', renderTagsTab);
$('pesquisarSubtags').addEventListener('input', renderTagsTab);
$('criarTag').addEventListener('click', () => criarTag($('novaTag')));
$('criarSubtag').addEventListener('click', () => criarSubtag($('novaSubtag'), $('paiNovaSubtag')));
$('novaTag').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); $('criarTag').click(); } });
$('novaSubtag').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); $('criarSubtag').click(); } });

// =====================================================================
//  ARRANQUE
// =====================================================================
(async function iniciar() {
    const inicial = location.hash.replace('#', '');
    if (['adicionar', 'produtos', 'tags'].includes(inicial)) abrirSeparador(inicial);

    try {
        await Promise.all([carregarTagsSubtags(), carregarProdutos(), carregarEstatisticas()]);
    } catch (err) {
        console.error(err);
        toast(err.message || 'Erro ao carregar dados.', 'error');
    }
})();
