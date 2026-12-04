<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div id="menu">
        <a href="#" aria-label="Abrir menu"><img src="../img/barramaisopc.png" alt="Menu"></a>
    </div>

    <div id="logo">
        <a href="index.php"><img src="../img/logo.png" alt="Logotipo"></a>
    </div>

    <div id="pesquisa">
        <form action="pesquisa.php" method="GET">
            <input
                type="search"
                name="pesquisa"
                placeholder="Pesquisar em toda a loja"
                required
            >
            <button type="submit">
                <img src="../img/procurar.png" alt="Pesquisar">
            </button>
        </form>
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

            <li>
                <a href="#" id="btn-carrinho" aria-label="Abrir carrinho"><img src="../img/carrinho.png" alt="Carrinho"></a>
            </li>
        </ul>
    </nav>
</header>

<div id="menu-overlay"></div>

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
                <a href="catalogosCliente.php">
                    <img src="../img/more.png" alt="Catálogo de produtos" class="icone-more">
                    <span>Catálogo de produtos</span>
                </a>
            </li>

            <li>
                <a href="pedidosCliente.php">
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

            <?php if (isset($_SESSION['cliente_tipo']) && $_SESSION['cliente_tipo'] === 'admin'): ?>
                <li class="item-admin">
                    <button type="button" class="btn-submenu-admin" aria-expanded="false">
                        <span class="esq-admin">
                            <img src="../img/engrenagem.png" alt="Painel admin" class="icone-engrenagem">
                            <span>Painel admin</span>
                        </span>
                        <span class="seta-admin">▾</span>
                    </button>

                    <ul class="submenu-admin">
                        <li><a href="admin.php">Cadastrar</a></li>
                        <li><a href="atualizarProduto.php">Atualizar</a></li>
                        <li><a href="excluirProduto.php">Excluir</a></li>
                    </ul>
                </li>
            <?php endif; ?>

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
        <div class="linha-pix">
            <span class="rotulo-pix">Total no Pix (10% OFF):</span>
            <strong id="carrinho-pix">R$ 2.141,10</strong>
        </div>
        <button type="button" id="btn-finalizar-compra">FINALIZAR COMPRA</button>
    </div>
</aside><!--FIM -->

<!-- Widget Chatbot Fixo no Canto Inferior Direito -->
<button type="button" id="btn-chatbot" aria-label="Abrir chat de atendimento">
    <img src="../img/chatbot.png" alt="Atendimento">
</button>

<section id="janela-chatbot" aria-label="Atendimento Dormir Bem Custa Pouco">
    <div class="chatbot-topo">
        <div>
            <strong>Atendimento</strong>
            <span>Dormir bem custa pouco</span>
        </div>
        <button type="button" id="fechar-chatbot" aria-label="Fechar chat">✕</button>
    </div>

    <div id="chatbot-mensagens" class="chatbot-mensagens">
        <div class="msg-bot">
            Olá! Como posso ajudar você hoje? Pergunte sobre nossos colchões, ofertas, Pix (10% OFF), frete ou pedidos.
        </div>
    </div>

    <form id="form-chatbot" class="chatbot-form">
        <input
            type="text"
            id="input-chatbot"
            placeholder="Digite sua dúvida..."
            autocomplete="off"
            required
        >
        <button type="submit">Enviar</button>
    </form>
</section>

<script>
    document.querySelectorAll('.btn-submenu-admin').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const itemAdmin = btn.closest('.item-admin');
            const aberto = itemAdmin.classList.toggle('aberto');
            btn.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        });
    });

    const btnChatbot = document.getElementById('btn-chatbot');
    const fecharChatbot = document.getElementById('fechar-chatbot');
    const janelaChatbot = document.getElementById('janela-chatbot');
    const formChatbot = document.getElementById('form-chatbot');
    const inputChatbot = document.getElementById('input-chatbot');
    const mensagensChatbot = document.getElementById('chatbot-mensagens');

    btnChatbot.addEventListener('click', () => {
        janelaChatbot.classList.toggle('aberto');
        if (janelaChatbot.classList.contains('aberto')) {
            inputChatbot.focus();
        }
    });

    fecharChatbot.addEventListener('click', () => {
        janelaChatbot.classList.remove('aberto');
    });

    function adicionarMensagem(texto, tipo) {
        const div = document.createElement('div');
        div.className = tipo === 'usuario' ? 'msg-usuario' : 'msg-bot';
        div.textContent = texto;
        mensagensChatbot.appendChild(div);
        mensagensChatbot.scrollTop = mensagensChatbot.scrollHeight;
        return div;
    }

    formChatbot.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pergunta = inputChatbot.value.trim();
        if (!pergunta) return;

        adicionarMensagem(pergunta, 'usuario');
        inputChatbot.value = '';

        const digitando = adicionarMensagem('Digitando...', 'bot');

        try {
            const response = await fetch('../DAO/chatbotApi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mensagem: pergunta })
            });

            const dados = await response.json();
            digitando.textContent = dados.resposta || 'Não entendi sua dúvida.';
        } catch (erro) {
            digitando.textContent = 'Erro de conexão com o atendimento.';
        }
    });
</script>