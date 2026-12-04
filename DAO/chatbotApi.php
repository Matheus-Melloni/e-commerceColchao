<?php
namespace lojaColchoes\Projeto\DAO;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['resposta' => 'Método não permitido.']);
    exit;
}

require_once __DIR__ . '/conexao.php';

use Throwable;

// Cole aqui a chave válida criada no Google AI Studio (geralmente começa com "AIza...")
$geminiApiKey = 'SUA_CHAVE_AIZA_AQUI';
$modelo       = 'gemini-2.5-flash';

$entrada  = json_decode(file_get_contents('php://input'), true);
$mensagem = trim($entrada['mensagem'] ?? '');

if ($mensagem === '') {
    echo json_encode(['resposta' => 'Digite uma dúvida para que eu possa ajudar.']);
    exit;
}

function responderPeloBanco($conn, string $texto): ?string
{
    $t = mb_strtolower($texto, 'UTF-8');

    // Produto mais barato
    if (str_contains($t, 'mais barato') || str_contains($t, 'menor preco') || str_contains($t, 'menor preço')) {
        $sql = "SELECT nome, preco, precoOferta, estoque
                FROM produto
                WHERE estoque > 0
                ORDER BY COALESCE(NULLIF(precoOferta, 0), preco) ASC
                LIMIT 1";
        $res = @mysqli_query($conn, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            $p = mysqli_fetch_assoc($res);
            $valor = (!empty($p['precoOferta']) && (float)$p['precoOferta'] > 0) ? (float)$p['precoOferta'] : (float)$p['preco'];
            return 'O produto mais barato disponível no momento é "' . $p['nome'] . '" por R$ ' . number_format($valor, 2, ',', '.') . ' (10% de desconto no Pix).';
        }
    }

    // Ofertas
    if (str_contains($t, 'oferta') || str_contains($t, 'promo')) {
        $sql = "SELECT nome, preco, precoOferta FROM produto WHERE emOferta = 1 AND estoque > 0 LIMIT 3";
        $res = @mysqli_query($conn, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            $itens = [];
            while ($p = mysqli_fetch_assoc($res)) {
                $valor = (!empty($p['precoOferta']) && (float)$p['precoOferta'] > 0) ? (float)$p['precoOferta'] : (float)$p['preco'];
                $itens[] = $p['nome'] . ' (R$ ' . number_format($valor, 2, ',', '.') . ')';
            }
            return 'Temos estas ofertas disponíveis: ' . implode(', ', $itens) . '.';
        }
    }

    return null;
}

try {
    $conexao = new Conexao();
    $conn    = $conexao->conectar();

    // Tenta buscar produtos completos com joins; se falhar por nome de coluna, busca direto da tabela produto
    $sql = "SELECT p.nome, p.descricaoCurta, p.medidas, p.materiais, p.preco, p.precoOferta, p.estoque, p.emOferta,
                   c.nome AS categoria, t.nome AS tamanho
            FROM produto p
            LEFT JOIN categoria c ON p.categoria_codigo = c.codigo
            LEFT JOIN tamanho t ON p.tamanho_codigo = t.codigo
            ORDER BY p.recomendado DESC, p.codigo DESC
            LIMIT 30";

    $result = @mysqli_query($conn, $sql);
    if (!$result) {
        $result = @mysqli_query($conn, "SELECT * FROM produto LIMIT 30");
    }

    $listaProdutos = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $precoBase   = isset($row['preco']) ? (float)$row['preco'] : 0.0;
            $precoOferta = isset($row['precoOferta']) ? (float)$row['precoOferta'] : 0.0;
            $precoNormal = 'R$ ' . number_format($precoBase, 2, ',', '.');
            $precoFinal  = ($precoOferta > 0)
                ? 'R$ ' . number_format($precoOferta, 2, ',', '.') . " (em oferta, antes {$precoNormal})"
                : $precoNormal;

            $estoqueVal = isset($row['estoque']) ? (int)$row['estoque'] : 1;
            $estoqueTxt = ($estoqueVal > 0) ? "{$estoqueVal} unidades em estoque" : 'sem estoque no momento';

            $detalhes = [
                "Produto: " . ($row['nome'] ?? 'Item'),
                !empty($row['categoria']) ? "Categoria: {$row['categoria']}" : null,
                !empty($row['tamanho']) ? "Tamanho: {$row['tamanho']}" : null,
                !empty($row['medidas']) ? "Medidas: {$row['medidas']}" : null,
                !empty($row['materiais']) ? "Materiais: {$row['materiais']}" : null,
                "Preço: {$precoFinal}",
                "Disponibilidade: {$estoqueTxt}",
                !empty($row['descricaoCurta']) ? "Resumo: {$row['descricaoCurta']}" : null,
            ];

            $listaProdutos[] = '- ' . implode(' | ', array_filter($detalhes));
        }
    }

    if ($geminiApiKey === '' || $geminiApiKey === 'SUA_CHAVE_AIZA_AQUI' || str_starts_with($geminiApiKey, 'AQ.')) {
        $respostaLocal = responderPeloBanco($conn, $mensagem);
        echo json_encode([
            'resposta' => $respostaLocal ?? 'Para respostas com IA, insira uma chave válida da Gemini API (AIza...) no arquivo DAO/chatbotApi.php.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $catalogoTexto = !empty($listaProdutos)
        ? implode("\n", $listaProdutos)
        : 'Nenhum produto cadastrado no catálogo no momento.';

    $instrucaoSistema = <<<TXT
Você é o assistente virtual oficial da loja online "Dormir bem custa pouco", especializada em colchões, camas, travesseiros e acessórios para dormir.
Regras da loja:
- Pagamentos via Pix têm 10% de desconto automático sobre o subtotal do carrinho.
- O frete e o prazo de entrega são calculados no fechamento do pedido de acordo com o CEP do endereço cadastrado.
- O cliente pode acompanhar seus pedidos acessando "Acompanhamento de pedidos" no menu lateral da loja.
- Responda sempre em português do Brasil, de forma educada, objetiva e direta (máximo de 3 a 4 frases curtas).
- Use APENAS os produtos e preços listados abaixo. Não invente produtos, medidas ou valores que não estejam no catálogo.

CATÁLOGO ATUAL DA LOJA:
{$catalogoTexto}
TXT;

    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=" . urlencode($geminiApiKey);

    $payload = [
        'systemInstruction' => [
            'parts' => [
                ['text' => $instrucaoSistema]
            ]
        ],
        'contents' => [
            [
                'role'  => 'user',
                'parts' => [
                    ['text' => $mensagem]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature'     => 0.4,
            'maxOutputTokens' => 300
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErro = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new \RuntimeException('Falha na conexão cURL: ' . $curlErro);
    }

    $dadosApi = json_decode($response, true);

    if ($httpCode !== 200) {
        $msgErroApi = $dadosApi['error']['message'] ?? 'Erro ao consultar a Gemini API.';
        throw new \RuntimeException($msgErroApi);
    }

    $respostaBot = $dadosApi['candidates'][0]['content']['parts'][0]['text'] ?? '';

    if (trim($respostaBot) === '') {
        $respostaBot = 'Desculpe, não consegui formular uma resposta agora. Pode repetir sua pergunta?';
    }

    echo json_encode(['resposta' => trim($respostaBot)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $fallback = null;
    if (isset($conn) && $conn) {
        $fallback = responderPeloBanco($conn, $mensagem);
    }

    http_response_code($fallback ? 200 : 500);
    echo json_encode([
        'resposta' => $fallback ?? 'No momento o atendimento automático está indisponível. Tente novamente em instantes.',
        'erro'     => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}