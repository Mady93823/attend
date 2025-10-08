<?php

// Direct test of Gemini API to isolate the issue
$apiKey = 'AIzaSyCW-OKS45hp9tcPR_yL9C2CRasrqOy_HsY'; // Replace with your actual API key
$model = 'gemini-2.5-flash';

$requestData = [
    'contents' => [
        [
            'role' => 'user',
            'parts' => [
                ['text' => 'Hello, this is a connection test. Please respond with a simple confirmation.']
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.7,
        'topP' => 0.8,
        'topK' => 40
    ],
    'safetySettings' => [
        [
            'category' => 'HARM_CATEGORY_HARASSMENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_HATE_SPEECH',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ]
    ]
];

$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'x-goog-api-key: ' . $apiKey,
    'Content-Type: application/json'
]);

echo "Making request to: $url\n";
echo "Request data: " . json_encode($requestData, JSON_PRETTY_PRINT) . "\n\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status Code: $httpCode\n";
echo "cURL Error: " . ($error ?: 'None') . "\n";
echo "Raw Response:\n";
echo "=============\n";
echo $response . "\n";
echo "=============\n\n";

if ($response) {
    echo "Response length: " . strlen($response) . " characters\n";
    echo "First 100 characters: " . substr($response, 0, 100) . "\n";
    
    // Check if it's HTML
    if (strpos(trim($response), '<') === 0) {
        echo "ERROR: Response appears to be HTML, not JSON!\n";
    } else {
        $decoded = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "JSON parsing: SUCCESS\n";
            echo "Decoded response: " . json_encode($decoded, JSON_PRETTY_PRINT) . "\n";
        } else {
            echo "JSON parsing: FAILED - " . json_last_error_msg() . "\n";
        }
    }
}

?>