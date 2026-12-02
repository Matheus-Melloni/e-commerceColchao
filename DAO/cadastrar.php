<?php
    namespace lojaColchoes\Projeto\DAO;

    use lojaColchoes\Projeto\DAO\Conexao;
    use Exception;

    class cadastrar{

        public function cadastrarCliente(Conexao $conexao,
                                         $nome,
                                         $cpf,
                                         $telefone,
                                         $dtNascimento,
                                         $email,
                                         $senha,
                                         $enderecoCodigo)
        {
            try{
                $Conn = $conexao->conectar(); //Essa é a sua conexão com o db
                $sql = "Insert into cliente(codigo, nome, cpf, telefone, dtNascimento, email, senha, endereco_codigo)
                        values ('','$nome','$cpf', '$telefone', '$dtNascimento', '$email', '$senha', '$enderecoCodigo')";

                $result = mysqli_query($Conn, $sql);

                if($result){
                    return "Cadastrado com sucesso";
                }
                return "Não cadastrado";

            }catch(Exception $erro){
                return "Algo deu errado $erro";
            }
        } //fim do método

    }//fim da class
?>
