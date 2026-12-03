<?php
namespace lojaColchoes\Projeto\Telas;
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DAO/conexao.php';
require_once '../DAO/cadastrar.php';

use lojaColchoes\Projeto\DAO\Conexao;
use lojaColchoes\Projeto\DAO\cadastrar;

$mensagem = "";

if (isset($_POST['btn_cadastrar'])) {
    $conexao        = new Conexao();
    $cadastrar      = new cadastrar();
    $enderecoCodigo = 1;

    $mensagem = $cadastrar->cadastrarCliente(
        $conexao,
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['telefone'],
        $_POST['dt_nascimento'],
        $_POST['email'],
        $_POST['senha'],
        $enderecoCodigo
    );
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar - Colchões, Camas</title>
  <link rel="icon" href="../img/icone.ico">
  <link rel="stylesheet" href="../css/cssCadastrar.css">
</head>
<body>

<!-- CABEÇALHO -->
  <header>
    <div id="menu">
      <button type="button" id="abrir-menu" style="background: none; border: none; cursor: pointer;">
        <img src="../img/barramaisopc.png" alt="Menu">
      </button>
      <span class="titulo-pagina">MINHA CONTA</span>
    </div>

    <div id="pesquisa">
      <input type="search" placeholder="Pesquisar em toda a loja">
    </div>

    <nav>
      <ul>
        <li>
          <a href="loginCliente.php">
            <img src="../img/usuario.png" alt="Minha conta">
            <div class="texto-conta">
              <small>Olá <?= isset($_SESSION['cliente_nome']) ? $_SESSION['cliente_nome'] : 'visitante!' ?></small>
              <span><?= isset($_SESSION['cliente_nome']) ? 'Minha conta' : 'Entrar' ?></span>
            </div>
          </a>
        </li>
        <li>
          <a href="#" id="abrir-carrinho">
            <img src="../img/carrinho.png" alt="Carrinho">
          </a>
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






  <!-- CONTEÚDO PRINCIPAL -->
  <main>

    <!-- BARRA DE NAVEGAÇÃO -->
    <section id="navegacao-conta">
      <div class="breadcrumb">
        <a href="index.php">Início</a> /
        <a href="login.php">Minha conta</a>
      </div>
      <span class="etiqueta-acesso">ACESSO À SUA CONTA</span>
    </section>

    <!-- CARD DE CADASTRO -->
    <section id="card-cadastro">
      <h1>Cadastrar</h1>

      <form method="POST">
        <div class="campo">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" placeholder="Nome completo">
        </div>

        <div class="campo">
          <label for="cpf">CPF</label>
          <input type="text" id="cpf" name="cpf" placeholder="CPF">
        </div>

        <div class="campo">
          <label for="endereco">Endereço</label>
          <input type="text" id="endereco" name="endereco" placeholder="Rua exemplo do exemplos">
        </div>

        <div class="campo">
          <label for="dt_nascimento">Data Nascimento</label>
          <input type="text" id="dt_nascimento" name="dt_nascimento" placeholder="Data de nascimento">
        </div>

        <div class="campo">
          <label for="telefone">Telefone</label>
          <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999">
        </div>

        <div class="campo">
          <label for="email">E-mail</label>
          <input type="text" id="email" name="email" placeholder="seuemail@exemplo.com">
        </div>

        <div class="campo">
          <label for="senha">Senha</label>
          <div class="input-senha">
            <input type="password" id="senha" name="senha" placeholder="Senha">
            <button type="button" class="toggle-senha" data-target="senha">Mostrar</button>
          </div>
        </div>

        <div class="campo">
          <label for="confirmar_senha">Confirmar Senha</label>
          <div class="input-senha">
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirmar senha">
            <button type="button" class="toggle-senha" data-target="confirmar_senha">Mostrar</button>
          </div>
        </div>

               <button type="submit" name="btn_cadastrar" class="btn-enviar">Cadastrar</button>

        <!-- MENSAGEM DE RETORNO DO PHP -->
        <div class="mensagem-retorno">
          <?php
            if (!empty($mensagem)) {
                echo $mensagem;
            }
          ?>
        </div>
      </form>
    </section>

  </main>

  <!-- RODAPÉ -->
  <footer>
    <section id="informacoes">
      <div class="sobre-loja">
        <img src="../img/logo.png" alt="Logotipo">
        <p>
          Dormir bem custa pouco. Oferecemos as melhores soluções em colchões e camas
          para o seu descanso, com entrega qualidade garantida.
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
          <li>atendimento@colcoes.com.br</li>
          <li>(11) 99999-9999</li>
        </ul>
      </div>
    </section>

    <!-- REDES SOCIAIS E PAGAMENTOS -->
    <section id="rodape-inferior">
      <div class="redes-sociais">
        <h3>NOSSAS REDES SOCIAIS</h3>
        <div class="icones-redes">
          <a href="#"><img src="../img/instagram.png" alt="Instagram"></a>
          <a href="#"><img src="../img/whatsapp.png" alt="WhatsApp"></a>
          <a href="#"><img src="../img/facebook.png" alt="Facebook"></a>
          <a href="#"><img src="../img/youtube.png" alt="YouTube"></a>
        </div>
      </div>

      <div class="pagamentos">
        <h3>FORMAS DE PAGAMENTO</h3>
        <div class="icones-pagamento">
          <img src="../img/mastercard.png" alt="Mastercard">
          <img src="../img/visa.png" alt="Visa">
          <img src="../img/pix.png" alt="Pix">
        </div>
      </div>
    </section>

    <!-- COPYRIGHT -->
    <div id="copyright">
      <p>
        © 2026 Colchões &amp; Camas Ltda. Todos os direitos reservados.
      </p>
      <p>
        CNPJ: 00.000.000/0001-00. Endereço: Av. Principal, 1234 - São Paulo/SP.
      </p>
    </div>
  </footer>

  <script>
    // Mostrar / Ocultar senha
    document.querySelectorAll('.toggle-senha').forEach((btn) => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
      });
    });

    // Abrir e fechar Menu Lateral e Carrinho Lateral
    const overlay        = document.getElementById('menu-overlay');
    const menuLateral    = document.getElementById('menu-lateral');
    const carrinhoLateral = document.getElementById('carrinho-lateral');

    document.getElementById('abrir-menu')?.addEventListener('click', () => {
      menuLateral?.classList.add('ativo');
      overlay?.classList.add('ativo');
    });

    document.getElementById('abrir-carrinho')?.addEventListener('click', (e) => {
      e.preventDefault();
      carrinhoLateral?.classList.add('ativo');
      overlay?.classList.add('ativo');
    });

    const fecharTudo = () => {
      menuLateral?.classList.remove('ativo');
      carrinhoLateral?.classList.remove('ativo');
      overlay?.classList.remove('ativo');
    };

    document.getElementById('fechar-menu')?.addEventListener('click', fecharTudo);
    document.getElementById('fechar-carrinho')?.addEventListener('click', fecharTudo);
    overlay?.addEventListener('click', fecharTudo);
  </script>

</body>
</html>
