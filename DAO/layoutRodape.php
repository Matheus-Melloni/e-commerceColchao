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

    if (btnAbrirMenu && btnFecharMenu && menuLateral && menuOverlay) {
        btnAbrirMenu.addEventListener('click', abrirMenu);
        btnFecharMenu.addEventListener('click', fecharTudo);
        menuOverlay.addEventListener('click', fecharTudo);
    }

    if (btnAbrirCarrinho && btnFecharCarrinho && carrinhoLateral && menuOverlay) {
        btnAbrirCarrinho.addEventListener('click', abrirCarrinho);
        btnFecharCarrinho.addEventListener('click', fecharTudo);
    }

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

        const elSubtotal = document.getElementById('carrinho-subtotal');
        const elPix = document.getElementById('carrinho-pix');

        if (elSubtotal) elSubtotal.textContent = formatarMoeda(subtotal);
        if (elPix) elPix.textContent = formatarMoeda(totalPix);
    }

    document.querySelectorAll('.item-carrinho').forEach((item) => {
        const btnMenos = item.querySelector('.qtd-menos');
        const btnMais = item.querySelector('.qtd-mais');
        const spanQtd = item.querySelector('.qtd-valor');

        if (btnMais && spanQtd) {
            btnMais.addEventListener('click', () => {
                spanQtd.textContent = parseInt(spanQtd.textContent, 10) + 1;
                atualizarTotais();
            });
        }

        if (btnMenos && spanQtd) {
            btnMenos.addEventListener('click', () => {
                const atual = parseInt(spanQtd.textContent, 10);
                if (atual > 1) {
                    spanQtd.textContent = atual - 1;
                } else {
                    item.remove();
                }
                atualizarTotais();
            });
        }
    });

    atualizarTotais();
</script>