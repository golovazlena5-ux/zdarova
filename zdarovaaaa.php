<?php
header('Content-Type: application/json; charset=utf-8');

define('SECRET_KEY', 'rand');
define('BOT_TOKEN', '8763686509:AAFTpbyzE6wnDah146i5pSOtDldQZbv5hps');
define('CHAT_ID', '7556497932');

$key = $_GET['key'] ?? '';
if ($key !== SECRET_KEY) {
    die(json_encode(['error' => 'Forbidden']));
}

$text = $_GET['text'] ?? '';
if (empty($text)) {
    die(json_encode(['error' => 'No text']));
}

$decoded_text = urldecode($text);

$url = "http://api.telegram.org/bot" . BOT_TOKEN . "/sendMessage";
$post_data = http_build_query([
    'chat_id' => CHAT_ID,
    'text' => $decoded_text,
    'parse_mode' => 'HTML'
]);

$options = ['http' => ['method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $post_data]];
$context = stream_context_create($options);
$response = @file_get_contents($url, false, $context);

if ($response && json_decode($response, true)['ok']) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>