<?php
$apiKey = 'AIzaSyA1Owagz7lof5lHAtIP8dz0J6zqrJudkBw'; // Remplace par ta vraie clé
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $apiKey;

$payload = json_encode([
    'contents' => [
        [
            'parts' => [
                ['text' => 'Bonjour, teste ça']
            ]
        ]
    ]
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
echo "Response:\n";
var_dump(json_decode($response, true));
?>
