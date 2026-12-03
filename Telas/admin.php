<?php
    namespace lojaColchoes\Projeto\Telas;
    use Exception;

    require_once '../DAO/conexao.php';
    require_once '../DAO/cadastrarProduto.php';

    use lojaColchoes\Projeto\DAO\Conexao;
    use lojaColchoes\Projeto\DAO\cadastrar; 

    $conexao = new Conexao();
    $cadastrar = new cadastrar(); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form method="POST">
        <label>Nome: </label>
        <input type="text" id="nome" name="nome"/><br><br>

        <label>Descrição Curta: </label>
        <input type="text" id="descricaoCurta" name="descricaoCurta"/><br><br>

        <label>Descrição Completa: </label>
        <textarea id="descricaoCompleta" name="descricaoCompleta"></textarea><br><br>

        <label>Medidas: </label>
        <input type="text" id="medidas" name="medidas"/><br><br>

        <label>Materiais: </label>
        <input type="text" id="materiais" name="materiais"/><br><br>

        <label>Preço: </label>
        <input type="text" id="preco" name="preco"/><br><br>

        <label>Preço Oferta: </label>
        <input type="text" id="precoOferta" name="precoOferta"/><br><br>

        <label>Estoque: </label>
        <input type="number" id="estoque" name="estoque"/><br><br>

        <label>Em Oferta (0 ou 1): </label>
        <input type="number" id="emOferta" name="emOferta"/><br><br>

        <label>Recomendado (0 ou 1): </label>
        <input type="number" id="recomendado" name="recomendado"/><br><br>

        <label>Código da Categoria: </label>
        <input type="number" id="categoriaCodigo" name="categoriaCodigo"/><br><br>

        <label>Código do Tamanho: </label>
        <input type="number" id="tamanhoCodigo" name="tamanhoCodigo"/><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <?php
        if(isset($_POST['nome'])){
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

            $mensagem = $cadastrar->cadastrarProduto($conexao,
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
                                                     $tamanhoCodigo);
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../Telas/index.php">Voltar</a></button>
</body>
</html>
