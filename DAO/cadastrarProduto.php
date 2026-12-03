<?php
    namespace lojaColchoes\Projeto\DAO;

    use lojaColchoes\Projeto\DAO\Conexao;
    use Exception;

    class cadastrar {

        public function cadastrarProduto(Conexao $conexao,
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
                                         $tamanhoCodigo)
        {
            try {
                $Conn = $conexao->conectar();

                // Trata campos opcionais para enviar NULL ao banco se estiverem vazios
                $precoOfertaSql = ($precoOferta === '' || $precoOferta === null) ? "NULL" : "'$precoOferta'";
                $tamanhoCodigoSql = ($tamanhoCodigo === '' || $tamanhoCodigo === null) ? "NULL" : "'$tamanhoCodigo'";

                $sql = "INSERT INTO produto (nome, descricaoCurta, descricaoCompleta, medidas, materiais, preco, precoOferta, estoque, emOferta, recomendado, categoria_codigo, tamanho_codigo)
                        VALUES ('$nome', '$descricaoCurta', '$descricaoCompleta', '$medidas', '$materiais', '$preco', $precoOfertaSql, '$estoque', '$emOferta', '$recomendado', '$categoriaCodigo', $tamanhoCodigoSql)";

                $result = mysqli_query($Conn, $sql);

                if($result){
                    return "Cadastrado com sucesso";
                }
                return "Não cadastrado: " . mysqli_error($Conn);

            } catch(Exception $erro) {
                return "Algo deu errado: " . $erro->getMessage();
            }
        }
    }
?>
