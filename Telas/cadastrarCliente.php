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
  <link rel="stylesheet" href="../css/layout.css">
  <link rel="stylesheet" href="../css/cssCadastrar.css">
</head>
<body>
  <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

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

  <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>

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
  </script>
</body>
</html>