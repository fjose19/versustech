<?php
// 1. ESTA É A CHAVE DE VALIDAÇÃO (Escolha a sua e coloque igual no painel da Meta)
define('VERIFY_TOKEN', 'MINHA_SENHA_SUPER_SECRETA_123');

// Identifica o método da requisição (GET ou POST)
$method = $_SERVER['REQUEST_METHOD'];

/**
 * 1. VALIDAÇÃO DO WEBHOOK (Requisição GET)
 * A Meta envia um GET para validar que o seu endpoint está ativo e seguro.
 */
if ($method === 'GET') {
    $mode = $_GET['hub_mode'] ?? null;
    $token = $_GET['hub_verify_token'] ?? null;
    $challenge = $_GET['hub_challenge'] ?? null;

    if ($mode && $token) {
        if ($mode === 'subscribe' && $token === VERIFY_TOKEN) {
            // Se o token bater, responde com o "challenge" e status 200
            http_response_code(200);
            echo $challenge;
            exit;
        } else {
            // Token incorreto
            http_response_code(403);
            echo "Acesso proibido";
            exit;
        }
    }
    http_response_code(400);
    echo "Parâmetros inválidos";
    exit;
}

/**
 * 2. RECEBIMENTO DE MENSAGENS (Requisição POST)
 * Aqui chegam as mensagens enviadas pelos usuários.
 */
if ($method === 'POST') {
    // Regra de Ouro da Meta: Responda com 200 OK IMEDIATAMENTE.
    // Isso evita que a Meta ache que o seu servidor caiu e reenvie a mesma mensagem.
    http_response_code(200);
    
    // Captura o corpo da requisição JSON (raw input)
    $raw_input = file_get_contents('php://input');
    $body = json_decode($raw_input, true);

    // Verifica se o evento vem de uma conta do WhatsApp Business
    if (isset($body['object']) && $body['object'] === 'whatsapp_business_account') {
        
        // Navega de forma segura pela estrutura do JSON
        $entry = $body['entry'][0] ?? null;
        $change = $entry['changes'][0] ?? null;
        $value = $change['value'] ?? null;

        if ($value && isset($value['messages'])) {
            $message = $value['messages'][0];
            $from = $message['from']; // Número do cliente
            $messageText = $message['text']['body'] ?? ''; // Texto da mensagem

            // --- Lógica de Processamento ---
            // Aqui você pode salvar no banco de dados, enviar para uma fila ou responder
            
            // Exemplo simples de log em arquivo para você testar localmente:
            $log_entry = "[" . date('Y-m-d H:i:s') . "] De: $from - Mensagem: \"$messageText\"\n";
            file_put_contents('webhook_log.txt', $log_entry, FILE_APPEND);
        }
    }
    exit;
}