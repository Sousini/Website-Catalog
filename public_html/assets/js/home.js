document.addEventListener("DOMContentLoaded", () => {

    const linhas = [
        {
            esquerda: { tipo: "imagem", src: "assets/images/ai.jpg" },
            centro:   { tipo: "texto", titulo: "Design e Conceito", logo: "assets/images/logotipos/brainstorm.svg", descricao: "Aliando a estética à funcionalidade e objetivos do produto, materializamos a sua ideia, o seu projeto, o seu sonho." },
            direita:  { tipo: "imagem", src: "assets/images/produto.jpg" }
        },
        {
            esquerda: { tipo: "texto", titulo: "Pré-Impressão", logo: "assets/images/logotipos/pen.svg", descricao: "O estudo do produto, perceber o que é, para que é, qual o público-alvo. A procura de respostas que desenvolvam um conceito e indiquem o caminho para o sucesso do design." },
            centro:   { tipo: "imagem", src: "assets/images/canon.jpg" },
            direita:  { tipo: "texto", titulo: "Impressão Digital", logo: "assets/images/logotipos/printer.svg", descricao: "A impressão digital é uma excelente resposta para um projeto rápido e de baixa tiragem. Garante uma qualidade contínua e rapidez em edição." }
        },
        {
            esquerda: { tipo: "imagem", src: "assets/images/uv.jpg" },
            centro:   { tipo: "texto", titulo: "Impressão UV", logo: "assets/images/logotipos/uv.svg", descricao: ""},
            direita:  { tipo: "imagem", src: "assets/images/laser.jpg" }
        },
        {
            esquerda: { tipo: "texto", titulo: "Corte e Gravação a Laser", logo: "assets/images/logotipos/laser.svg", descricao: ""},
            centro:   { tipo: "imagem", src: "assets/images/speed.jpg" },
            direita:  { tipo: "texto", titulo: "Impressão Offset", logo: "assets/images/logotipos/offset.svg", descricao: "A impressão em offset permite uma maior qualidade de imagem numa variedade de formatos, suportes e técnicas. Esta é a melhor opção quando o projecto tem um alcance mediano ou superior de tiragens." }
        },
        {
            esquerda: { tipo: "imagem", src: "assets/images/cilindrica.jpg" },
            centro:   { tipo: "texto", titulo: "Corte e Vinco", logo: "assets/images/logotipos/corte.svg", descricao: ""},
            direita:  { tipo: "imagem", src: "assets/images/maquinaColar.jpg" }
        },
        {
            esquerda: { tipo: "texto", titulo: "Acabamentos", logo: "assets/images/logotipos/acabamentos.svg", descricao: "Aqui o produto adquire a sua maior singularidade e, porque é nos pormenores que reside o sucesso, oferecemos uma grande variedade de acabamentos que destacarão e elevarão o seu produto."},
            centro:   { tipo: "imagem", src: "assets/images/controloQualidade.jpg" },
            direita:  { tipo: "texto", titulo: "Controlo e Qualidade", logo: "assets/images/logotipos/controloqualidade.svg", descricao: "Desde a receção à saída do produto final, o seu projeto é sempre acompanhado pelo maior rigor e precisão facilitado pela integração de estratégias de qualidade e controlo que visam a satisfação do cliente e respeitam os nossos propósitos de desenvolvimento económico e sustentável de ambos os parceiros." }
        }   
    ];

    const grid = document.getElementById("servicosGrid");

    // Limpar grid antes de adicionar (caso já tenha conteúdo)
    grid.innerHTML = '';

    // Criar os itens do grid
    linhas.forEach(linha => {
        ["esquerda", "centro", "direita"].forEach(posicao => {
            const item = linha[posicao];
            const div = document.createElement("div");

            div.classList.add("grid-item", "reveal", item.tipo);

            if (item.tipo === "imagem") {
                div.innerHTML = `<img src="/${item.src}" alt="${item.alt || ''}" loading="lazy" decoding="async">`;
            } else if (item.tipo === "texto") {
                div.innerHTML = `
                    ${item.logo ? `<img class="logo" src="/${item.logo}" alt="" loading="lazy">` : ""}
                    <h3>${item.titulo}</h3>
                    <p>${item.descricao}</p>
                `;
            }

            grid.appendChild(div);
        });
    });

    // Chamar animações agora que os elementos existem
    // Verificar se as funções existem antes de chamá-las
    if (typeof setupReveal === 'function') {
        setupReveal('.reveal, .reveal-slide-left, .reveal-slide-right');
    } else {
        console.warn('setupReveal não está definido');
    }
    
    if (typeof setupParallax === 'function') {
        setupParallax('.parallax');
    } else {
        console.warn('setupParallax não está definido');
    }
    
    if (typeof setupStagger === 'function') {
        setupStagger('.grid-item', 100);
    } else {
        console.warn('setupStagger não está definido');
    }

    // Verificar se Facebook está carregado e forçar renderização
    setTimeout(() => {
        if (typeof FB !== 'undefined') {
            console.log('Renderizando widgets Facebook desde home.js');
            FB.XFBML.parse();
        }
    }, 3000);
});