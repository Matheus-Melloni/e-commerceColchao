<?php
namespace lojaColchoes\Projeto\Telas;

session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DAO/conexao.php';
require_once '../DAO/atualizar.php';

use lojaColchoes\Projeto\DAO\Conexao;
use lojaColchoes\Projeto\DAO\Atualizar;

$mensagem = "";

$codigoCliente = (int) ($_SESSION['cliente_codigo'] ?? $_SESSION['codigo'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexao   = new Conexao();
    $atualizar = new Atualizar();

    // 1. Formulário de Dados Pessoais
    if (isset($_POST['btn_atualizar_dados'])) {
        if (!empty($_POST['nome'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'nome', $_POST['nome']);
            $_SESSION['cliente_nome'] = $_POST['nome'];
        }

        if (!empty($_POST['cpf'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'cpf', $_POST['cpf']);
        }

        if (!empty($_POST['nascimento'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'dtNascimento', $_POST['nascimento']);
        }

        if (!empty($_POST['email'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'email', $_POST['email']);
        }

        // Atualização do telefone
        if (!empty($_POST['telefone'])) {
            $mensagem = $atualizar->atualizarCliente(
                $conexao,
                $codigoCliente,
                'telefone',
                $_POST['telefone']
            );
        }
    }





        if (isset($_POST['btn_atualizar_dados'])) {
        if (!empty($_POST['nome'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'nome', $_POST['nome']);
            $_SESSION['cliente_nome'] = $_POST['nome'];
        }

        if (!empty($_POST['cpf'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'cpf', $_POST['cpf']);
        }

        if (!empty($_POST['nascimento'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'dtNascimento', $_POST['nascimento']);
        }

        if (!empty($_POST['email'])) {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'email', $_POST['email']);
        }

        // Atualização do telefone
        if (!empty($_POST['telefone'])) {
            $mensagem = $atualizar->atualizarCliente(
                $conexao,
                $codigoCliente,
                'telefone',
                $_POST['telefone']
            );
        }
    }

    // 2. Formulário de Alterar Senha
    if (isset($_POST['btn_atualizar_senha'])) {
        $novaSenha      = $_POST['nova_senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';

        if ($novaSenha === '' || $confirmarSenha === '') {
            $mensagem = "Preencha a nova senha e a confirmação.";
        } elseif ($novaSenha !== $confirmarSenha) {
            $mensagem = "A nova senha e a confirmação não coincidem.";
        } else {
            $mensagem = $atualizar->atualizarCliente($conexao, $codigoCliente, 'senha', $novaSenha);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Usuário - Dormir Bem Custa Pouco</title>
    <link rel="stylesheet" href="../css/cssGrncUsuario.css">
    <link rel="icon" href="../img/icone.ico">
</head>

<body>
    <header>
        <div id="menu">
            <a href="#">
                <img src="../img/barramaisopc.png" alt="Menu">
            </a>

            <a href="index.php">
                    <span>MINHA CONTA</span>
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
            <a href="index.php">Início</a> / <span>Gerenciamento de Usuário</span>
        </nav>

        <section id="titulo-pagina">
            <h1>Gerenciamento de Usuário</h1>
            <p>Gerencie seus dados pessoais, endereços de entrega ou administre os usuários do sistema.</p>
            <?php if ($mensagem !== ''): ?>
                <div class="mensagem-feedback">
                    <?= $mensagem ?>
                </div>
            <?php endif; ?>
        </section>

        <div id="conteudo-usuario">
            <div class="coluna-esquerda">
                <section class="card" id="dados-pessoais">
                    <div class="card-topo">
                        <h2><img src="../img/usuario.png" alt=""> Dados Pessoais</h2>
                        <span class="verificada">Conta Verificada</span>
                    </div>

                    <form action="" method="post">
                        <div class="campo">
                            <label for="nome">Nome Completo</label>
                            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_SESSION['cliente_nome'] ?? 'Mariana dos Santos Oliveira') ?>">
                        </div>

                        <div class="linha">
                            <div class="campo">
                                <label for="cpf">CPF</label>
                                <input type="text" id="cpf" name="cpf" placeholder="999.999.999-00">
                            </div>

                            <div class="campo">
                                <label for="nascimento">Data de Nascimento</label>
                                <input type="date" id="nascimento" name="nascimento">
                            </div>
                        </div>

                        <div class="linha">
                            <div class="campo">
                                <label for="email">E-mail</label>
                                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com">
                            </div>

                            <div class="campo">
                                <label for="telefone">Telefone / WhatsApp</label>
                                <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999">
                            </div>
                        </div>

                        <div class="acoes">
                            <button type="submit" name="btn_atualizar_dados" class="botao-preto">
                                <img src="../img/check.png" alt="">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>
                </section>

                <section class="card" id="alterar-senha">
                    <div class="card-topo">
                        <h2><img src="../img/chave.png" alt=""> Alterar Senha</h2>
                    </div>

                    <form action="" method="post">
                        <div class="campo">
                            <label for="senha-atual">Senha Atual</label>
                            <input type="password" id="senha-atual" name="senha_atual" placeholder="••••••••••">
                        </div>

                        <div class="campo">
                            <label for="nova-senha">Nova Senha</label>
                            <input type="password" id="nova-senha" name="nova_senha" placeholder="••••••••••">
                        </div>

                        <div class="campo">
                            <label for="confirmar-senha">Confirmar Nova Senha</label>
                            <input type="password" id="confirmar-senha" name="confirmar_senha" placeholder="••••••••••">
                        </div>

                        <div class="acoes">
                            <button type="submit" name="btn_atualizar_senha" class="botao-preto">Atualizar Senha</button>
                        </div>
                    </form>
                </section>
            </div>

            <section class="card" id="enderecos">
                <div class="card-topo">
                    <h2><img src="../img/localizacao.png" alt=""> Endereços de Entrega</h2>
                    <button type="button" class="botao-preto">+ Novo Endereço</button>
                </div>

                <article class="endereco principal">
                    <div class="endereco-titulo">
                        <h3>Casa (Principal)</h3>
                        <span class="selo">Principal</span>
                    </div>

                    <p>
                        <strong>Rua das Acácias, 450 - Apto 82</strong><br>
                        <strong>Jardim do Mar • São Bernardo do Campo - SP</strong><br>
                        <strong>CEP: 09750-610</strong>
                    </p>

                    <div class="endereco-acoes">
                        <button type="button" class="botao-excluir">Excluir</button>
                    </div>
                </article>

                <article class="endereco">
                    <div class="endereco-titulo">
                        <h3>Casa de Campo</h3>
                    </div>

                    <p>
                        <strong>Estrada Municipal do Sol, Km 12</strong><br>
                        <strong>Vale Verde • Atibaia - SP</strong><br>
                        <strong>CEP: 12940-000</strong>
                    </p>

                    <div class="endereco-acoes">
                        <button type="button" class="botao-excluir">Excluir</button>
                        <button type="button" class="botao-preto">Definir principal</button>
                    </div>
                </article>
            </section>
        </div>
    </main>

    <footer>
        <section id="informacoes">
            <div class="sobre-loja">
                <img src="../img/logo.png" alt="Dormir Bem Custa Pouco">
                <p>
                    Dormir bem custa pouco. Oferecemos as melhores soluções em colchões e camas para o seu descanso,
                    com entrega de qualidade garantida.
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
                <a href="#"><img src="../img/instagram.png" alt="Instagram"></a>
                <a href="#"><img src="../img/whatsapp.png" alt="WhatsApp"></a>
                <a href="#"><img src="../img/facebook.png" alt="Facebook"></a>
                <a href="#"><img src="../img/youtube.png" alt="YouTube"></a>
            </div>

            <div class="pagamentos">
                <h3>FORMAS DE PAGAMENTO</h3>
                <img src="../img/mastercard.png" alt="Mastercard">
                <img src="../img/visa.png" alt="Visa">
                <img src="../img/pix.png" alt="Pix">
            </div>
        </section>

        <div id="copyright">
            <p>© 2026 Dormir Bem Custa Pouco. Todos os direitos reservados.</p>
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