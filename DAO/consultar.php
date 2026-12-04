<?php
    namespace lojaColchoes\Projeto\DAO;

    use Exception;

    class Consultar
{
    public function loginCliente(Conexao $conexao, string $email, string $senha)
    {
        try {
            $conn = $conexao->conectar();
            
            // Previne SQL Injection básico no email
            $email = mysqli_real_escape_string($conn, $email);

            $sql = "SELECT codigo, nome, email, senha, tipo FROM cliente WHERE email = '$email' LIMIT 1";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                $cliente = mysqli_fetch_assoc($result);

                // Verifica se a senha digitada bate com o hash salvo no banco
                if (password_verify($senha, $cliente['senha'])) {
                    return $cliente; // Retorna os dados do cliente logado
                }
            }

            return false; // E-mail não encontrado ou senha incorreta
        } catch (Exception $erro) {
            return false;
        }
    }

    public function listarProdutos(Conexao $conexao)
    {
        try {
            $conn = $conexao->conectar();
            $sql = "SELECT * FROM produto ORDER BY codigo DESC";
            $result = mysqli_query($conn, $sql);

            $produtos = [];
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $produtos[] = $row;
                }
            }
            return $produtos;
        } catch (Exception $erro) {
            return [];
        }
    }
}