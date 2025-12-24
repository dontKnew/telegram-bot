<?php 
// START Config File...
const APP_URL = "https://nutrimitha.phpmasterr.com/telegram";

const BOT_TOKEN = "7335571528:AAGYyEuulQxuES6mw2-OJpe7x51xa-yBFbM";

const API_URL = "https://api.telegram.org/bot" . BOT_TOKEN;

const TELEGRAM_CHAT_ID = "6448024033"; 

const WEBHOOK_URL = "webhook.php"; 
// END Config File...



//START Helper Method...
function sendMessage($message, $chat_id) {
    $website = API_URL;
    $sendMessageUrl = $website . "/sendMessage";

    $postData = [
        'chat_id' => $chat_id,
        'text'    => $message,
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $sendMessageUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpcode == 200) {
        return true;
    } else {
        echo "Error sending message: " . $response;
        exit;
    }
}
function setWebhook() {
    $website = API_URL;
    $setWebhookUrl = $website . "/setWebhook";
    if(empty(WEBHOOK_URL)){
        echo "WEBHOOK_URL is not defined in config.php file.";
        exit;
    }
    $url = APP_URL . "/" . WEBHOOK_URL;
    $postData = [
        'url' => $url,
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $setWebhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpcode == 200) {
        return $response;
    } else {
        echo "Error setting webhook: " . $response;
        exit;
    }
}

function removeWebhook() {
    $website = API_URL;
    $removeWebhookUrl = $website . "/deleteWebhook";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $removeWebhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpcode == 200) {
        return $response;
    } else {
        echo "Error removing webhook: " . $response;
        exit;
        return false;
    }
}
// END Helper Method...