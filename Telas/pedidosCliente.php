<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pedidos - Dormir Bem Custa Pouco</title>
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/cssPedidos.css">
    <link rel="icon" href="../img/icone.ico">
</head>
<body>
    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

    <main>
        <nav id="breadcrumb" aria-label="Navegação estrutural">
            <a href="#">Minha Conta</a> / <span>Meus Pedidos</span>
        </nav>

        <section id="titulo-pagina">
            <h1>Acompanhamento de Pedidos</h1>
            <p>Acompanhe em tempo real o status da entrega dos seus colchões e enxovais.</p>
        </section>

        <section id="filtros">
            <input type="search" placeholder="Buscar por nº do pedido (ex: #DB-202689) ou produto...">
            <div class="botoes-filtro">
                <button type="button" class="ativo">Todos</button>
                <button type="button">Em Transporte</button>
                <button type="button">Entregue</button>
                <button type="button">Aguardando Pagamento</button>
            </div>
        </section>

        <section id="rastreamento">
            <div class="rastreamento-topo">
                <div class="rastreamento-titulo">
                    <span>RASTREAMENTO DETALHADO</span>
                    <h2>Pedido #DB-202689</h2>
                </div>
                <div class="codigo-rastreio">
                    <p>Rastreio: <strong id="codigo">BR984512039DB</strong></p>
                    <button type="button">
                        <img src="../img/copiar.png" alt="">
                        Copiar
                    </button>
                </div>
            </div>

            <div class="rastreamento-resumo">
                <div>
                    <span>Previsão / Status de Entrega</span>
                    <strong>28/11/2026</strong>
                </div>
                <div>
                    <span>Forma de Pagamento</span>
                    <strong>Pix (10% OFF aplicado)</strong>
                </div>
                <div>
                    <span>Valor Total</span>
                    <strong>R$ 2.539,00</strong>
                </div>
            </div>

            <ol class="linha-tempo">
                <li class="concluido">
                    <img src="../img/pedido-realizado.png" alt="">
                    <strong>Pedido Realizado</strong>
                    <time>22/11 10:14</time>
                </li>
                <li class="concluido">
                    <img src="../img/pagamento-aprovado.png" alt="">
                    <strong>Pagamento Aprovado</strong>
                    <time>22/11 10:16</time>
                </li>
                <li class="concluido">
                    <img src="../img/em-separacao.png" alt="">
                    <strong>Em Separação</strong>
                    <time>23/11 15:40</time>
                </li>
                <li class="atual">
                    <img src="../img/em-transporte.png" alt="">
                    <strong>Em Transporte</strong>
                    <time>25/11 08:20</time>
                </li>
                <li class="pendente">
                    <img src="../img/entregue.png" alt="">
                    <strong>Entregue</strong>
                    <time>Previsto 28/11</time>
                </li>
            </ol>

            <p class="itens-pedido">
                <strong>Itens do pedido:</strong>
                1x Colchão Queen Molas Ensacadas Royal Comfort + 1x Jogo de Lençol 400 Fios
            </p>
        </section>

        <section id="historico">
            <h2>HISTÓRICO DE PEDIDOS</h2>

            <article class="pedido selecionado">
                <div class="pedido-numero">
                    <strong>#DB-202689</strong>
                    <span>Data: 22/11/2026</span>
                </div>
                <div class="pedido-itens">
                    <span>Resumo dos Itens</span>
                    <p>1x Colchão Queen Molas Ensacadas Royal Comfort + 1x J...</p>
                </div>
                <div class="pedido-total">
                    <span>Total</span>
                    <strong>R$ 2.539,00</strong>
                </div>
                <div class="pedido-status">
                    <span class="status transporte">Em Transporte</span>
                    <a href="#">Visualizando rastreio ↑</a>
                </div>
            </article>

            <article class="pedido">
                <div class="pedido-numero">
                    <strong>#DB-202541</strong>
                    <span>Data: 10/10/2026</span>
                </div>
                <div class="pedido-itens">
                    <span>Resumo dos Itens</span>
                    <p>1x Kit 2 Travesseiros Viscoelástico NASA Ergonomic</p>
                </div>
                <div class="pedido-total">
                    <span>Total</span>
                    <strong>R$ 189,00</strong>
                </div>
                <div class="pedido-status">
                    <span class="status entregue">Entregue</span>
                    <a href="#">Clique para rastrear</a>
                </div>
            </article>

            <article class="pedido">
                <div class="pedido-numero">
                    <strong>#DB-202702</strong>
                    <span>Data: 26/11/2026</span>
                </div>
                <div class="pedido-itens">
                    <span>Resumo dos Itens</span>
                    <p>1x Conjunto Cama Box Baú Casal + Colchão Ortopédico</p>
                </div>
                <div class="pedido-total">
                    <span>Total</span>
                    <strong>R$ 1.790,00</strong>
                </div>
                <div class="pedido-status">
                    <span class="status aguardando">Aguardando Pagamento</span>
                    <a href="#">Clique para rastrear</a>
                </div>
            </article>
        </section>
    </main>

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>
</body>
</html>