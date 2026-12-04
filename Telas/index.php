<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colchões e Camas</title>
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../img/icone.ico">
</head>
<body>
    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

    <main>
        <section id="banner">
            <button type="button" class="anterior"></button>
            <figure>
                <img src="../img/banner2.png" alt="Promoção de colchões e camas">
            </figure>
            <button type="button" class="proximo"></button>
        </section>

        <section id="categorias">
            <nav>
                <ul>
                    <li><a href="#">Solteiro</a></li>
                    <li><a href="#">Casal</a></li>
                    <li><a href="#">King Size</a></li>
                    <li><a href="#">Queen</a></li>
                    <li><a href="#">Infantil</a></li>
                </ul>
            </nav>
        </section>

        <section id="produtos">
            <h2>Encontre o que procura</h2>
            <div class="categorias-produtos">
                <figure><img src="../img/colchao1.png" alt="Colchões"><figcaption>COLCHÕES</figcaption></figure>
                <figure><img src="../img/camaBox.png" alt="Cama box"><figcaption>CAMA BOX</figcaption></figure>
                <figure><img src="../img/travesseiro.png" alt="Travesseiros"><figcaption>TRAVESSEIRO</figcaption></figure>
                <figure><img src="../img/roupacama.png" alt="Roupa de cama"><figcaption>ROUPA DE CAMA</figcaption></figure>
            </div>
        </section>

        <section id="beneficios">
            <div class="beneficio">
                <p>
                    Frete grátis<br>
                    Grátis para Todo Brasil<br>
                    itens selecionados
                </p>
            </div>
            <div class="beneficio">
                <p>
                    Até 12x sem Juros<br>
                    Desconto Extra 12%
                </p>
            </div>
            <div class="beneficio">
                <p>
                    18% OFF no Pix<br>
                    desconto à vista
                </p>
            </div>
        </section>

        <section id="ofertas">
            <h2>TUDO QUE ESTÁ EM OFERTA</h2>
            <div class="lista-ofertas">
                <article class="produto">
                    <img src="../img/camaCasal.png" alt="Produto em oferta">
                    <button type="button">COMPRAR</button>
                </article>
                <article class="produto">
                    <img src="../img/camaSolteiro.png" alt="Produto em oferta">
                    <button type="button">COMPRAR</button>
                </article>
                <article class="produto">
                    <img src="../img/travesseirosOF.png" alt="Produto em oferta">
                    <button type="button">COMPRAR</button>
                </article>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>
</body>
</html>