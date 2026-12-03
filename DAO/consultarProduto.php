<?php
    namespace lojaColchoes\Projeto\DAO;

    use lojaColchoes\Projeto\DAO\Conexao;
    use Exception;

    class consultar{

        public function consultarProdutos(Conexao $conexao) {
            try {
                $Conn = $conexao->conectar();
                $sql = "SELECT * FROM produto";
                $result = mysqli_query($Conn, $sql);
                
                return $result; // Retorna a lista de produtos encontrados
            } catch (Exception $erro) {
                return "Erro ao consultar: " . $erro->getMessage();
            }
        }//fim da função
    }//fim class
?>