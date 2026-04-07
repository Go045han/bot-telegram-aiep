<?php

$token = "8710324994:AAHzldvG_sftNoAu8OxKV5GHQ74VgHaPo7k";
$website = "https://api.telegram.org/bot" . $token;

$input = file_get_contents("php://input");
$update = json_decode($input, true);

if (!isset($update['message'])) {
    exit;
}

$chatId = $update['message']['chat']['id'];
$message = strtolower(trim($update['message']['text'] ?? ""));

switch ($message) {
    case '/start':
        $response = "Hola, dime un producto del supermercado y te diré en qué pasillo está.";
        break;

    case 'carne':
    case 'queso':
    case 'jamon':
    case 'jamón':
        $response = "El producto está en el Pasillo 1";
        break;

    case 'leche':
    case 'yogurth':
    case 'cereal':
        $response = "El producto está en el Pasillo 2";
        break;

    case 'bebidas':
    case 'bebida':
    case 'jugos':
    case 'jugo':
        $response = "El producto está en el Pasillo 3";
        break;

    case 'pan':
    case 'pasteles':
    case 'pastel':
    case 'tortas':
    case 'torta':
        $response = "El producto está en el Pasillo 4";
        break;

    case 'detergente':
    case 'lavaloza':
        $response = "El producto está en el Pasillo 5";
        break;

    default:
        $response = "No entiendo la pregunta";
        break;
}

sendMessage($chatId, $response);

function sendMessage($chatId, $response) {
    global $website;
    file_get_contents($website . "/sendMessage?chat_id=" . $chatId . "&text=" . urlencode($response));
}

?>