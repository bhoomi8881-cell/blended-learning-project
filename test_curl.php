<?php
echo "cURL enabled: ";
var_dump(function_exists('curl_init'));

$ch = curl_init("http://127.0.0.1:11434/api/tags");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

if ($response === false) {
    echo "<br>cURL error: " . htmlspecialchars(curl_error($ch));
} else {
    echo "<br>Ollama connection successful!";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}

curl_close($ch);
?>