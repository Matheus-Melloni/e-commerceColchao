<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalhes do Produto - Colchões e Camas</title>

    <link rel="stylesheet" href="../css/cssProduto.css">
    <link rel="icon" href="../img/icone.ico">
    <link rel="stylesheet" href="../css/cssProdutos.css">
</head>

<body>

    <!-- CABEÇALHO -->
    <header>

        <div id="menu">
            <a href="index.html">
                <img src="../img/barramaisopc.png" alt="Menu">
            </a>
            <span class="titulo-pagina">MINHA CONTA</span>
        </div>

        <div id="pesquisa">
            <input type="search" placeholder="Pesquisar em toda a loja">
        </div>

        <nav>
            <ul>
                <li>
                    <a href="login.html">
                        <img src="../img/usuario.webp" alt="Minha conta">
                        <div class="texto-conta">
                            <small>Olá visitante!</small>
                            <span>Entrar</span>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <img src="../img/carrinho.png" alt="Carrinho">
                    </a>
                </li>
            </ul>
        </nav>

    </header>


    <!-- CONTEÚDO PRINCIPAL -->
    <main>

        <!-- BARRA DE NAVEGAÇÃO (BREADCRUMB) -->
        <section id="navegacao-produto">
            <div class="breadcrumb">
                <a href="index.html">Início</a> / <a href="#">Produtos</a> / <span>Detalhes do produto</span>
            </div>
            <span class="etiqueta-pagina">VISUALIZAÇÃO DO PRODUTO</span>
        </section>


        <!-- GRADE PRINCIPAL DO PRODUTO -->
        <section id="grade-produto">

            <!-- LINHA 1 - ESQUERDA: GALERIA DO PRODUTO -->
            <div class="card-produto galeria">
                <span class="subtitulo-card">GALERIA DO PRODUTO</span>

                <div class="area-imagem">
                    <img src="../img/produto1.png" alt="Imagens do produto">
                </div>

                <span class="contador-imagem">01 / 01</span>
            </div>


            <!-- LINHA 1 - DIREITA: DETALHES E COMPRA -->
            <div class="card-produto detalhes-compra">
                <span class="subtitulo-card">DETALHES DO PRODUTO</span>

                <h1>Nome e descrição</h1>
                <p class="descricao-curta">
                    Confira os detalhes e as especificações do produto antes de comprar.
                </p>

                <hr class="divisor">

                <div class="campo-quantidade">
                    <label for="quantidade">Quantidade</label>
                    <select id="quantidade">
                        <option value="1">1 unidade</option>
                        <option value="2">2 unidades</option>
                        <option value="3">3 unidades</option>
                        <option value="4">4 unidades</option>
                    </select>
                    <small>Selecione a quantidade desejada.</small>
                </div>

                <div class="botoes-acao">
                    <button type="button" class="btn-comprar">Comprar</button>
                    <button type="button" class="btn-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>


            <!-- LINHA 2 - ESQUERDA: ESPECIFICAÇÕES DO PRODUTO -->
            <div class="card-produto especificacoes">
                <h2>Especificações do produto</h2>
                <p class="subtexto">Informações e características</p>

                <details class="item-acordeao">
                    <summary>Descrição</summary>
                    <p>Colchão de alta densidade com conforto ortopédico e tecido antiácaro.</p>
                </details>

                <details class="item-acordeao">
                    <summary>Medidas</summary>
                    <p>Largura: 1,38m | Comprimento: 1,88m | Altura: 0,28m.</p>
                </details>

                <details class="item-acordeao">
                    <summary>Materiais</summary>
                    <p>Espuma D33 certificada, molas ensacadas e revestimento em malha.</p>
                </details>
            </div>


            <!-- LINHA 2 - DIREITA: CÁLCULO DE FRETE -->
            <div class="card-produto frete">
                <h2>Cálculo de frete</h2>
                <p class="subtexto">Informe seu CEP para consultar a entrega.</p>

                <form class="form-frete" action="#">
                    <input type="text" placeholder="00000-000" maxlength="9">
                    <button type="submit">Calcular</button>
                </form>

                <a href="#" class="link-cep">Não sei meu CEP</a>
            </div>

        </section>


        <!-- RECOMENDAÇÕES -->
        <section id="recomendacoes">

            <div class="topo-recomendacoes">
                <div>
                    <h2>Recomendações</h2>
                    <p>Explore outros produtos</p>
                </div>

                <div class="controles-carrossel">
                    <button type="button" aria-label="Anterior">❮</button>
                    <button type="button" aria-label="Próximo">❯</button>
                </div>
            </div>

            <div class="lista-recomendados">

                <article class="card-recomendado">
                    <div class="thumb-produto">
                        <img src="../img/produto1.png" alt="Produto recomendado">
                    </div>
                    <h3>Produto recomendado</h3>
                    <button type="button">Comprar</button>
                </article>

                <article class="card-recomendado">
                    <div class="thumb-produto">
                        <img src="../img/produto2.png" alt="Produto recomendado">
                    </div>
                    <h3>Produto recomendado</h3>
                    <button type="button">Comprar</button>
                </article>

                <article class="card-recomendado">
                    <div class="thumb-produto">
                        <img src="../img/produto3.png" alt="Produto recomendado">
                    </div>
                    <h3>Produto recomendado</h3>
                    <button type="button">Comprar</button>
                </article>

            </div>

        </section>

    </main>


    <!-- RODAPÉ -->
    <footer>
        <div id="rodape-simples">
            <span>Sua conta. Seu espaço.</span>
            <div class="links-rodape">
                <a href="#">Atendimento</a>
                <a href="#">Privacidade</a>
                <a href="#">Termos de uso</a>
            </div>
        </div>
    </footer>

</body>
</html>