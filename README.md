# Tipografia Freitas — Site e painel de gestão

Site institucional e catálogo de produtos para a **Tipografia Freitas**, gráfica em Ronfe (Guimarães) desde 1979, com painel de gestão próprio para adicionar, editar e organizar os produtos.

> *Company website and product catalogue for a Portuguese print shop, with a custom admin panel. Built with PHP, MySQL and vanilla JavaScript.*

🔗 **Site:** [tipografiafreitas.com](https://tipografiafreitas.com)

![Página inicial](docs/capturas/inicio.jpg)

---

## Destaques

- **Catálogo com filtros e pesquisa:** produtos organizados por secção, tags e subtags, com pesquisa por nome (sem acentos nem maiúsculas), miniaturas, carregamento progressivo ("Ver mais") e imagem ampliada com navegação por teclado e gestos.
- **Pedido de orçamento num clique:** cada produto tem um botão que abre o email com o nome do produto já preenchido.
- **Painel de gestão à medida:** adicionar produtos (arrastar e largar a imagem), editar, apagar vários de uma vez, e gerir tags e subtags com contagem de produtos. Funciona no computador e no telemóvel.
- **Tratamento automático de imagens:** cada foto enviada é validada pelo conteúdo, endireitada (EXIF), reduzida para 2000 px, convertida para JPG (ou PNG se tiver transparência) e ganha uma miniatura de 700 px. Uma foto de 5 MB fica com 300–500 KB.
- **Desempenho:** miniaturas, `loading="lazy"`, compressão e cache no servidor, versões automáticas de CSS/JS e conteúdo externo (Facebook, Google Maps) carregado só quando é preciso.
- **SEO:** títulos e descrições por página, Open Graph para partilhas, dados estruturados `LocalBusiness`, `sitemap.xml` e `robots.txt` gerados automaticamente.
- **Modo "site em obras":** liga e desliga com um ficheiro, responde com código 503 (não prejudica o SEO) e deixa o administrador ver o site normal.

| Catálogo | Pedido de orçamento |
| --- | --- |
| ![Catálogo](docs/capturas/catalogo.jpg) | ![Pedir orçamento](docs/capturas/orcamento.jpg) |

| Painel: produtos | Painel: edição |
| --- | --- |
| ![Painel de produtos](docs/capturas/painel_produtos.jpg) | ![Editar produto](docs/capturas/painel_editar.jpg) |

| Serviços | Contactos |
| --- | --- |
| ![Serviços](docs/capturas/servicos.jpg) | ![Contactos](docs/capturas/contactos.jpg) |

---

## Tecnologias

- **Backend:** PHP 7.4+ (compatível com PHP 8.x), MySQL / MariaDB via `mysqli`, extensão GD para imagens
- **Frontend:** HTML, CSS (variáveis, grid, responsivo) e JavaScript sem frameworks
- **Servidor:** Apache / LiteSpeed com `.htaccess` (endereços limpos, HTTPS, cache, compressão)
- **Letra:** Inter, alojada no próprio site · **Ícones:** Font Awesome

## Segurança

- Dados de acesso à base de dados fora da pasta pública (`config/`)
- Validação real das imagens (`getimagesize`), nomes gerados pelo servidor e pasta `uploads/` sem execução de PHP
- Token CSRF em todos os pedidos do painel e no login
- Limite de 5 tentativas de login falhadas por IP (bloqueio de 15 minutos)
- Cookies de sessão `HttpOnly`, `SameSite` e `Secure`; sessão termina após 2 horas sem uso
- Consultas com *prepared statements* e escape de todo o texto mostrado na página

## Estrutura

```
config/
  conn.example.php        modelo da ligação à base de dados (copiar para conn.php)
database/
  schema.sql              estrutura das tabelas
docs/capturas/            imagens deste README
public_html/
  index.php, contactos.php
  catalogo/               página do catálogo (Artes Gráficas / Brindes)
  gestao/                 painel de gestão (login, painel, verificar imagens)
  api/                    pedidos do painel e do catálogo (produto, tag, subtag, auth)
  includes/               cabeçalho, rodapé, sessão, tratamento de imagens
  assets/                 css, js, fonts, images, docs
  uploads/produtos/       fotografias dos produtos (+ thumbs/)
  manutencao.html         página "site em obras"
```

## Correr localmente

1. Criar uma base de dados MySQL e importar `database/schema.sql`.
2. Copiar `config/conn.example.php` para `config/conn.php` e preencher os dados.
3. Criar um utilizador do painel (instruções no fim de `schema.sql`).
4. Servir a pasta `public_html/` com Apache (XAMPP, MAMP ou semelhante), para as regras do `.htaccess` funcionarem.
5. Abrir `/gestao` para entrar no painel.

Para usar o modo "site em obras", trocar `TROCAR_ESTA_CHAVE` por uma chave própria em `.htaccess`, `catalogo/.htaccess`, `obras-acesso.php` e `includes/manutencao.php`, e criar o ficheiro `public_html/manutencao.on`.

---

## Créditos

Desenvolvido por **(o teu nome)** para a Tipografia Freitas.

O logótipo, as fotografias e os textos pertencem à Tipografia Freitas e estão aqui apenas para apresentação do projeto. O código é mostrado como portefólio; não está disponível para reutilização sem autorização.
