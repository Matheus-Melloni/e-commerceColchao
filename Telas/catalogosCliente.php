<?php
    session_start();
    require_once '../DAO/conexao.php';
    require_once '../DAO/consultar.php';

    use lojaColchoes\Projeto\DAO\Conexao;
    use lojaColchoes\Projeto\DAO\Consultar; // Ajuste conforme o nome da sua classe

    $conexao = new Conexao();
    $consultar = new Consultar();
    $listaProdutos = $consultar->listarProdutos($conexao);
    $totalProdutos = count($listaProdutos);
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos - Dormir Bem Custa Pouco</title>
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/cssCatalogo.css">
    <link rel="icon" href="../img/icone.ico">
</head>
<body>

    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>
    
    <main>
        <nav id="breadcrumb" aria-label="Navegação estrutural">
            <a href="index.php">Início</a> / <span>Catálogo de produtos</span>
        </nav>

        <section id="titulo-catalogo">
            <div>
                <h1>Catálogo de produtos</h1>
                <p>Encontre o conforto ideal com tecnologia ortopédica, molas ensacadas e espuma certificada.</p>
            </div>
            <div class="ordenacao">
                <span class="rotulo">VISUALIZAÇÃO DO PRODUTO</span>
                <div>
                    <span><?= $totalProdutos ?> produto(s) encontrado(s)</span>
                    <select aria-label="Ordenar produtos">
                        <option>Ordenar: Mais vendidos</option>
                        <option>Menor preço</option>
                        <option>Maior preço</option>
                        <option>Mais recentes</option>
                    </select>
                </div>
            </div>
        </section>

        <div id="conteudo-catalogo">
            <aside id="filtros">
                <div class="filtros-topo">
                    <img src="../img/filtro.png" alt="Filtros">
                    <button type="button">Limpar</button>
                </div>

                <fieldset>
                    <legend>Categoria</legend>
                    <label><input type="checkbox" checked> Colchões</label>
                    <label><input type="checkbox" checked> Cama Box</label>
                    <label><input type="checkbox" checked> Travesseiro</label>
                    <label><input type="checkbox" checked> Roupa de Cama</label>
                </fieldset>

                <div class="filtro-tamanho">
                    <label for="tamanho">Tamanho</label>
                    <select id="tamanho">
                        <option>Todos os tamanhos</option>
                        <option>Solteiro</option>
                        <option>Casal</option>
                        <option>Queen</option>
                        <option>King Size</option>
                    </select>
                </div>

                <fieldset>
                    <legend>TECNOLOGIA / TIPO</legend>
                    <label><input type="checkbox" checked> Molas Ensacadas</label>
                    <label><input type="checkbox" checked> Espuma D33</label>
                    <label><input type="checkbox" checked> Ortopédico</label>
                </fieldset>

                <div class="filtro-preco">
                    <div class="preco-topo">
                        <label for="preco">PREÇO MÁXIMO</label>
                        <strong>R$ 4.500</strong>
                    </div>
                    <input type="range" id="preco" min="100" max="4500" value="4500">
                    <div class="preco-limites">
                        <span>R$ 100</span>
                        <span>R$ 4.500</span>
                    </div>
                </div>
            </aside>

<section id="lista-produtos">
    <?php if ($totalProdutos > 0): ?>
        <?php foreach ($listaProdutos as $prod): ?>
            <?php
                // Define os preços e descontos dinamicamente
                $precoBase = ($prod['emOferta'] == 1 && !empty($prod['precoOferta'])) ? $prod['precoOferta'] : $prod['preco'];
                $precoPix = $precoBase * 0.90; // 10% OFF no Pix
                $valorParcela = $precoBase / 12;
            ?>
            <article class="card-produto">
                <!-- Como a tabela produto ainda não tem coluna de imagem, usa uma imagem padrão -->
                <img src="../img/produto-1.png" alt="<?= htmlspecialchars($prod['nome']) ?>">

                <div class="card-info">
                    <span class="categoria"><?= htmlspecialchars($prod['materiais']) ?></span>
                    <h2><?= htmlspecialchars($prod['nome']) ?></h2>
                    <p class="specs"><?= htmlspecialchars($prod['medidas']) ?> • <?= htmlspecialchars($prod['descricaoCurta']) ?></p>

                    <?php if ($prod['emOferta'] == 1 && !empty($prod['precoOferta'])): ?>
                        <del>R$ <?= number_format($prod['preco'], 2, ',', '.') ?></del>
                    <?php endif; ?>

                    <p class="preco">R$ <?= number_format($precoPix, 2, ',', '.') ?> <small>no Pix (10% OFF)</small></p>
                    <p class="parcelas">ou R$ <?= number_format($precoBase, 2, ',', '.') ?> em até 12x de R$ <?= number_format($valorParcela, 2, ',', '.') ?> sem juros</p>
                    <button type="button">Comprar</button>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Nenhum produto cadastrado no momento.</p>
    <?php endif; ?>
</section>

        </div>
    </main>

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>
</body>
</html>
