<?php
namespace lojaColchoes\Projeto\Telas;

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DAO/conexao.php';

use lojaColchoes\Projeto\DAO\Conexao;
use Throwable;

$mensagem = "";

if (isset($_POST['btn_entrar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    try {
        $conexao = new Conexao();
        $conn    = $conexao->conectar();

        $emailLimpo = mysqli_real_escape_string($conn, $email);
        $sql        = "SELECT codigo, nome, email, senha, tipo FROM cliente WHERE email = '$emailLimpo' LIMIT 1";
        $result     = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $cliente = mysqli_fetch_assoc($result);

            if (password_verify($senha, $cliente['senha']) || $senha === $cliente['senha']) {
                $_SESSION['cliente_codigo'] = $cliente['codigo'];
                $_SESSION['cliente_nome']   = $cliente['nome'];
                $_SESSION['cliente_email']  = $cliente['email'];
                $_SESSION['cliente_tipo']   = $cliente['tipo'];

                header("Location: index.php");
                exit;
            } else {
                $mensagem = "<p style='color: red; margin-bottom: 15px;'>E-mail ou senha incorretos!</p>";
            }
        } else {
            $mensagem = "<p style='color: red; margin-bottom: 15px;'>E-mail ou senha incorretos!</p>";
        }
    } catch (Throwable $e) {
        $mensagem = "<p style='color: red; margin-bottom: 15px;'>Erro detectado: " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta - Colchões e Camas</title>
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/cssLogin.css">
    <link rel="icon" href="../img/icone.ico">
</head> 
<body>

    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

    <main>
        <section id="navegacao-conta">
            <div class="breadcrumb">
                <a href="index.php">Início</a> / <span>Minha conta</span>
            </div>
            <span class="etiqueta-acesso">ACESSO À SUA CONTA</span>
        </section>

        <section id="card-login">
            <div class="login-banner">
                <div class="banner-topo">
                    <span class="subtitulo-banner">BEM-VINDO À SUA CONTA</span>
                    <h1>Tudo seu.<br>Em um só<br>lugar.</h1>
                    <p>
                        Acesse sua conta para acompanhar
                        seus pedidos e continuar de onde parou.
                    </p>
                </div>

                <div class="banner-rodape">
                    <hr>
                    <p>Mais simples.<br>Do seu jeito.</p>
                </div>
            </div>

            <div class="login-formulario">
                <h2>Olá, de novo.</h2>
                <p class="instrucao">Entre com seu e-mail e senha para continuar.</p>

                <?php if (!empty($mensagem)) echo $mensagem; ?>

                <form action="" method="POST">
                    <div class="campo">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
                    </div>

                    <div class="campo">
                        <label for="senha">Senha</label>
                        <div class="input-senha">
                            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                            <button type="button" id="toggleSenha">Mostrar</button>
                        </div>
                    </div>

                    <div class="opcoes-login">
                        <label class="lembrar">
                            <input type="checkbox"> Lembrar de mim
                        </label>
                        <a href="#" class="esqueci-senha">Esqueci minha senha</a>
                    </div>

                    <button type="submit" name="btn_entrar" class="btn-entrar">Entrar</button>
                </form>

                <div class="divisor"></div>

                <div class="area-cadastro">
                    <h3>Não é cliente?</h3>
                    <p>Faça parte! Crie sua conta para começar.</p>
                    <a href="cadastrarCliente.php" class="btn-cadastrar">Cadastre-se</a>
                    <span class="aviso-dados">Seus dados, sempre com você.</span>
                </div>
            </div>
        </section>

        <div id="rodape-main">
            <span>Sua conta. Seu espaço.</span>
            <div class="links-mini">
                <a href="#">Atendimento</a>
                <a href="#">Privacidade</a>
                <a href="#">Termos de uso</a>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>

    <script>
        const toggleBtn = document.getElementById('toggleSenha');
        const senhaInput = document.getElementById('senha');

        toggleBtn.addEventListener('click', () => {
            const isPassword = senhaInput.type === 'password';
            senhaInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
        });
    </script>
</body>
</html>