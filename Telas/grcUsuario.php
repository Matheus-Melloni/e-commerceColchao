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
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/cssGrncUsuario.css">
    <link rel="icon" href="../img/icone.ico">
</head>

<body>

    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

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

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>
    
</body>

</html>