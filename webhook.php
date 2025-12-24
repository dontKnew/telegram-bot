<?php
require_once __DIR__ . '/config.php';
$website = API_URL;
try {
    $update = file_get_contents("php://input");
    file_put_contents('webhookResponseData.txt', $update . PHP_EOL, FILE_APPEND); 
    $update = json_decode($update, true);
    if(isset($update['message']['chat']['id'])) {
        $chat_id = $update['message']['chat']['id'];
        if(isset($update['message']['text']) && trim($update['message']['text']) == '/myChatId') {
            $responseText = "Your chat ID is: ";
            sendMessage($responseText, $chat_id);
            sendMessage($chat_id, $chat_id);
        }else if(isset($update['message']['text']) && trim($update['message']['text']) == '/start') {
            $responseText = "Welcome! You can use the /myChatId command to get your chat ID.";
            sendMessage($responseText, $chat_id);
        }else {
            $responseText = "Hello, I am Notifier Bot. Use /myChatId to get your chat ID.";
            sendMessage($responseText, $chat_id);
        }
    }
} catch (Exception $e) {
    file_put_contents('webhookResponseData.txt', "TelegramWebhookError: " . $e->getMessage() . PHP_EOL, FILE_APPEND); 
}


