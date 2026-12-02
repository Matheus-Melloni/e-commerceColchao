<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos - Dormir Bem Custa Pouco</title>
    <link rel="stylesheet" href="../css/cssCatalogo.css">
    <link rel="icon" href="../img/icone.ico">
</head>
<body>
    <header>
                <div id="menu">
                <a href="#">
                        <img src="../img/barramaisopc.png" alt="Menu">
                </a>

                <a href="index.html">
                        <span>CATÁLOGO</span>
                </a>
                </div>
                <div id="pesquisa">
                <input type="search" placeholder="Pesquisar em toda a loja">
                </div>
                <nav>
            <ul>
                <li>
                <?php if (isset($_SESSION['cliente_nome'])): ?>
                        <?php $primeiroNome = explode(' ', trim($_SESSION['cliente_nome']))[0]; ?>
                        <a href="grcUsuario.php">
                            <img src="../img/usuario.png" alt="Minha conta">
                            <span>Olá, <strong><?= htmlspecialchars($primeiroNome) ?></strong></span>
                        </a>
                    <?php else: ?>
                        <a href="loginCliente.php">
                            <img src="../img/usuario.png" alt="Minha conta">
                            <span>Entrar</span>
                        </a>
                    <?php endif; ?>
                </li>

                <?php if (isset($_SESSION['cliente_nome'])): ?>
                    <li>
                        <a href="logout.php">Sair</a>
                    </li>
                <?php endif; ?>
                </li>
                <li>
                    <a href="#" id="btn-carrinho" aria-label="Abrir carrinho"><img src="../img/carrinho.png" alt="Carrinho"></a>
                </li>
                
            </ul>
        </nav>
    </header>


    <!-- Menu Lateral (Esquerda) -->
    <aside id="menu-lateral">
        <div class="menu-topo">
            <span>Dormir bem custa pouco</span>
            <button type="button" id="fechar-menu" aria-label="Fechar menu">✕</button>
        </div>

        <div class="menu-conteudo">
            <p class="menu-subtitulo">NAVEGAÇÃO RÁPIDA</p>
            <ul>
                <li>
                    <a href="#">
                        <img src="../img/more.png" alt="Catálogo de produtos" class="icone-more">
                        <span>Catálogo de produtos</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <img src="../img/transporte.png" alt="Acompanhamento de pedidos" class="icone-transporte">
                        <span>Acompanhamento de pedidos</span>
                    </a>
                </li>

                <li>
                    <a href="<?= isset($_SESSION['cliente_nome']) ? 'grcUsuario.php' : 'loginCliente.php' ?>">
                        <img src="../img/user.png" alt="Minha conta & Endereço" class="icone-user">
                        <span>Minha conta & Endereço</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <img src="../img/engrenagem.png" alt="Painel admin" class="icone-engrenagem">
                        <span>Painel admin</span>
                    </a>
                </li>

                <?php if (isset($_SESSION['cliente_nome'])): ?>
                    <li>
                        <a href="logout.php">
                            <span>Sair da conta</span>
                        </a>
                    </li>
                <?php endif; ?>
                
            </ul>
        </div>
    </aside><!--FIM -->

    <!-- Carrinho Lateral (Direita) -->
    <aside id="carrinho-lateral">
        <div class="carrinho-topo">
            <div class="carrinho-titulo">
                <img src="../img/carrinhola.png" alt="Meu Carrinho" class="icone-carrinho">
                <span>Meu Carrinho</span>
            </div>
            <button type="button" id="fechar-carrinho" aria-label="Fechar carrinho">✕</button>
        </div>

        <div class="carrinho-itens">
            <div class="item-carrinho" data-preco="2190.00">
                <img src="../img/produto1.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                <div class="item-info">
                    <h4>Colchão Queen Molas Ensacadas Royal Comfort</h4>
                    <p class="item-preco-unit">R$ 2.190,00</p>
                    <div class="item-qtd">
                        <button type="button" class="qtd-menos">-</button>
                        <span class="qtd-valor">1</span>
                        <button type="button" class="qtd-mais">+</button>
                    </div>
                </div>
            </div>

            <div class="item-carrinho" data-preco="189.00">
                <img src="../img/travesseiro.png" alt="Kit 2 Travesseiros Viscoelástico NASA Ergonomic">
                <div class="item-info">
                    <h4>Kit 2 Travesseiros Viscoelástico NASA Ergonomic</h4>
                    <p class="item-preco-unit">R$ 189,00</p>
                    <div class="item-qtd">
                        <button type="button" class="qtd-menos">-</button>
                        <span class="qtd-valor">1</span>
                        <button type="button" class="qtd-mais">+</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="carrinho-rodape">
            <div class="linha-resumo">
                <span class="rotulo-subtotal">Subtotal:</span>
                <strong id="carrinho-subtotal">R$ 2.379,00</strong>
            </div>
            <div class="linha-resumo linha-pix">
                <span class="rotulo-pix">Total no Pix (10% OFF):</span>
                <strong id="carrinho-pix">R$ 2.141,10</strong>
            </div>
            <button type="button" id="btn-finalizar-compra">FINALIZAR COMPRA</button>
        </div>
    </aside><!--FIM -->
    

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
                    <span>8 produtos encontrados</span>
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
                <article class="card-produto">
                    <img src="../img/produto-1.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>

                <article class="card-produto">
                    <img src="../img/produto-2.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>

                <article class="card-produto">
                    <img src="../img/produto-3.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>

                <article class="card-produto">
                    <img src="../img/produto-4.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>

                <article class="card-produto">
                    <img src="../img/produto-5.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>

                <article class="card-produto">
                    <img src="../img/produto-6.png" alt="Colchão Queen Molas Ensacadas Royal Comfort">
                    <div class="card-info">
                        <span class="categoria">Colchões • Molas Ensacadas</span>
                        <h2>Colchão Queen Molas Ensacadas Royal Comfort</h2>
                        <p class="specs">158×198×32cm • Pillow Top EuroPillow • Suporta até 140kg</p>
                        <del>R$ 1.990,00</del>
                        <p class="preco">R$ 1.971,00 <small>no Pix (10% OFF)</small></p>
                        <p class="parcelas">ou R$ 2.190,00 em até 12x de R$182,50 sem juros</p>
                        <button type="button">Comprar</button>
                    </div>
                </article>
            </section>
        </div>
    </main>

    <footer>
        <section id="informacoes">
            <div class="sobre-loja">
                <img src="../img/logo.png" alt="Logotipo">
                <p>
                    Dormir bem custa pouco. Oferecemos as melhores soluções em colchões e camas para o seu descanso, com entrega de qualidade garantida.
                </p>
            </div>
            <div class="links-uteis">
                <h3>LINKS ÚTEIS</h3>
                <ul>
                    <li><a href="#">Quem Somos</a></li>
                    <li><a href="#">Nossas Lojas</a></li>
                    <li><a href="#">Trabalhe Conosco</a></li>
                    <li><a href="#">Políticas de Privacidade</a></li>
                    <li><a href="#">Termos de Uso</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="contato">
                <h3>FALE CONOSCO</h3>
                <ul>
                    <li>Central de Ajuda / FAQ</li>
                    <li>Fale Conosco</li>
                    <li>Meus Pedidos</li>
                    <li>Trocas e Devoluções</li>
                    <li>Políticas de Entrega</li>
                    <li>atendimento@colchoes.com.br</li>
                    <li>(11) 99999-9999</li>
                </ul>
            </div>
        </section>

        <section id="rodape-inferior">
            <div class="redes-sociais">
                <h3>NOSSAS REDES SOCIAIS</h3>

                <a href="https://www.instagram.com" target="_blank">
                    <img src="../img/instagram.png" alt="Instagram">
                </a>

                <a href="https://web.whatsapp.com/" target="_blank">
                    <img src="../img/whatsapp.png" alt="WhatsApp">
                </a>

                <a href="https://www.facebook.com" target="_blank">
                    <img src="../img/facebook.png" alt="Facebook">
                </a>

                <a href="https://www.youtube.com" target="_blank">
                    <img src="../img/youtube.png" alt="YouTube">
                </a>
            </div>
            <div class="pagamentos">
                <h3>FORMAS DE PAGAMENTO</h3>
                <img src="../img/mastercard.png" alt="Mastercard">
                <img src="../img/visa.png" alt="Visa">
                <img src="../img/pix.png" alt="Pix">
            </div>
        </section>

        <div id="copyright">
            <p>© 2026 Colchões e Camas. Todos os direitos reservados.</p>
            <p>CNPJ: 00.000.000/0001-00</p>
        </div>
    </footer>
     <script>
        const btnAbrirMenu = document.querySelector('#menu a');
        const btnFecharMenu = document.getElementById('fechar-menu');
        const menuLateral = document.getElementById('menu-lateral');

        const btnAbrirCarrinho = document.getElementById('btn-carrinho');
        const btnFecharCarrinho = document.getElementById('fechar-carrinho');
        const carrinhoLateral = document.getElementById('carrinho-lateral');

        const menuOverlay = document.getElementById('menu-overlay');

        function fecharTudo() {
            menuLateral.classList.remove('ativo');
            carrinhoLateral.classList.remove('ativo');
            menuOverlay.classList.remove('ativo');
        }

        function abrirMenu(e) {
            e.preventDefault();
            carrinhoLateral.classList.remove('ativo');
            menuLateral.classList.add('ativo');
            menuOverlay.classList.add('ativo');
        }

        function abrirCarrinho(e) {
            e.preventDefault();
            menuLateral.classList.remove('ativo');
            carrinhoLateral.classList.add('ativo');
            menuOverlay.classList.add('ativo');
        }

        btnAbrirMenu.addEventListener('click', abrirMenu);
        btnFecharMenu.addEventListener('click', fecharTudo);

        btnAbrirCarrinho.addEventListener('click', abrirCarrinho);
        btnFecharCarrinho.addEventListener('click', fecharTudo);

        menuOverlay.addEventListener('click', fecharTudo);

        function formatarMoeda(valor) {
            return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        }

        function atualizarTotais() {
            let subtotal = 0;

            document.querySelectorAll('.item-carrinho').forEach((item) => {
                const preco = parseFloat(item.dataset.preco);
                const qtd = parseInt(item.querySelector('.qtd-valor').textContent, 10);
                subtotal += preco * qtd;
            });

            const totalPix = subtotal * 0.9;

            document.getElementById('carrinho-subtotal').textContent = formatarMoeda(subtotal);
            document.getElementById('carrinho-pix').textContent = formatarMoeda(totalPix);
        }

        document.querySelectorAll('.item-carrinho').forEach((item) => {
            const btnMenos = item.querySelector('.qtd-menos');
            const btnMais = item.querySelector('.qtd-mais');
            const spanQtd = item.querySelector('.qtd-valor');

            btnMais.addEventListener('click', () => {
                spanQtd.textContent = parseInt(spanQtd.textContent, 10) + 1;
                atualizarTotais();
            });

            btnMenos.addEventListener('click', () => {
                const atual = parseInt(spanQtd.textContent, 10);
                if (atual > 1) {
                    spanQtd.textContent = atual - 1;
                } else {
                    item.remove();
                }
                atualizarTotais();
            });
        });

        atualizarTotais();
    </script>
</body>
</html>
