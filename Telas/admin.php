<?php
    namespace lojaColchoes\Projeto\Telas;
    use Exception;

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['cliente_tipo']) || $_SESSION['cliente_tipo'] !== 'admin') {
        header('Location: loginCliente.php');
        exit;
    }

    require_once '../DAO/conexao.php';
    require_once '../DAO/cadastrarProduto.php';

    use lojaColchoes\Projeto\DAO\Conexao;
    use lojaColchoes\Projeto\DAO\cadastrar;

    $conexao = new Conexao();
    $cadastrar = new cadastrar();

    $mensagem = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
        $nome              = $_POST['nome'];
        $descricaoCurta    = $_POST['descricaoCurta'];
        $descricaoCompleta = $_POST['descricaoCompleta'];
        $medidas           = $_POST['medidas'];
        $materiais         = $_POST['materiais'];
        $preco             = $_POST['preco'];
        $precoOferta       = $_POST['precoOferta'];
        $estoque           = $_POST['estoque'];
        $emOferta          = $_POST['emOferta'];
        $recomendado       = $_POST['recomendado'];
        $categoriaCodigo   = $_POST['categoriaCodigo'];
        $tamanhoCodigo     = $_POST['tamanhoCodigo'];

        $mensagem = $cadastrar->cadastrarProduto(
            $conexao,
            $nome,
            $descricaoCurta,
            $descricaoCompleta,
            $medidas,
            $materiais,
            $preco,
            $precoOferta,
            $estoque,
            $emOferta,
            $recomendado,
            $categoriaCodigo,
            $tamanhoCodigo
        );
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Cadastrar Produto</title>
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/cssAdmin.css">
    <link rel="icon" href="../img/icone.ico">
</head>
<body>
    <?php require_once __DIR__ . '/../DAO/layoutTopo.php'; ?>

    <main>
        <section class="painel-adm">
            <div class="topo-adm">
                <div>
                    <span>ÁREA ADMINISTRATIVA</span>
                    <h1>Cadastrar Produto</h1>
                </div>
                <a href="index.php" class="btn-voltar">Voltar para a loja</a>
            </div>

            <?php if ($mensagem !== ""): ?>
                <div class="mensagem-retorno">
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="grid-form">
                    <div class="campo campo-full">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>

                    <div class="campo campo-full">
                        <label for="descricaoCurta">Descrição Curta</label>
                        <input type="text" id="descricaoCurta" name="descricaoCurta">
                    </div>

                    <div class="campo campo-full">
                        <label for="descricaoCompleta">Descrição Completa</label>
                        <textarea id="descricaoCompleta" name="descricaoCompleta"></textarea>
                    </div>

                    <div class="campo">
                        <label for="medidas">Medidas</label>
                        <input type="text" id="medidas" name="medidas">
                    </div>

                    <div class="campo">
                        <label for="materiais">Materiais</label>
                        <input type="text" id="materiais" name="materiais">
                    </div>

                    <div class="campo">
                        <label for="preco">Preço</label>
                        <input type="text" id="preco" name="preco">
                    </div>

                    <div class="campo">
                        <label for="precoOferta">Preço Oferta</label>
                        <input type="text" id="precoOferta" name="precoOferta">
                    </div>

                    <div class="campo">
                        <label for="estoque">Estoque</label>
                        <input type="number" id="estoque" name="estoque">
                    </div>

                    <div class="campo">
                        <label for="emOferta">Em Oferta (0 ou 1)</label>
                        <input type="number" id="emOferta" name="emOferta" min="0" max="1">
                    </div>

                    <div class="campo">
                        <label for="recomendado">Recomendado (0 ou 1)</label>
                        <input type="number" id="recomendado" name="recomendado" min="0" max="1">
                    </div>

                    <div class="campo">
                        <label for="categoriaCodigo">Código da Categoria</label>
                        <input type="number" id="categoriaCodigo" name="categoriaCodigo">
                    </div>

                    <div class="campo campo-full">
                        <label for="tamanhoCodigo">Código do Tamanho</label>
                        <input type="number" id="tamanhoCodigo" name="tamanhoCodigo">
                    </div>
                </div>

                <button type="submit" class="btn-salvar">Cadastrar Produto</button>
            </form>
        </section>
    </main>

    <?php require_once __DIR__ . '/../DAO/layoutRodape.php'; ?>
</body>
</html>