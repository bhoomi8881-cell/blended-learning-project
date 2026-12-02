
<?php
header('Content-Type: text/plain; charset=utf-8');

$payload = json_encode([
    'model' => 'qwen3:4b',
    'messages' => [
        [
            'role' => 'user',
            'content' => 'Explain cloud computing in simple words with one example.'
        ]
    ],
    'stream' => false,
    'think' => false,
    'options' => [
        'num_predict' => 200
    ]
]);

$ch = curl_init('http://127.0.0.1:11434/api/chat');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 240
]);

$result = curl_exec($ch);
$error = curl_error($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP status: " . $status . "\n\n";

if ($result === false) {
    echo "cURL error: " . $error;
} else {
    echo $result;
}
?>
