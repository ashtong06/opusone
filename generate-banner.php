<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(E_ALL);

/*
|--------------------------------------------------------------------------
| 1. LOAD ENV (Hostinger Safe)
|--------------------------------------------------------------------------
*/
$envPath = __DIR__ . '/.env';

if (!file_exists($envPath)) {
    echo json_encode(['error' => '.env file missing']);
    exit;
}

$env = parse_ini_file($envPath, false, INI_SCANNER_RAW);
$apiKey = trim($env['OPENAI_API_KEY'] ?? '');

if (!$apiKey) {
    echo json_encode(['error' => 'OPENAI_API_KEY not configured']);
    exit;
}

/*
|--------------------------------------------------------------------------
| 2. GET INPUT
|--------------------------------------------------------------------------
*/
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['error' => 'Invalid JSON input']);
    exit;
}

$projectName   = trim($input['projectName'] ?? '');
$ticker        = trim($input['ticker'] ?? '');
$desc          = trim($input['description'] ?? '');
$primaryColor  = trim($input['primaryColor'] ?? '');
$secondaryColor= trim($input['secondaryColor'] ?? '');
$theme         = trim($input['theme'] ?? '');
$techStack     = trim($input['techStack'] ?? '');

if (!$desc) {
    echo json_encode(['error' => 'Banner description is required']);
    exit;
}

/*
|--------------------------------------------------------------------------
| 3. BUILD PROFESSIONAL PROMPT
|--------------------------------------------------------------------------
*/

$prompt = "Design a professional horizontal website hero banner.\n";
$prompt .= "Keep all important text and main subject centered with safe margins. Avoid placing text near edges.\n";
$prompt .= "Leave generous padding on left and right sides.\n";
$prompt .= "High quality, sharp typography, cinematic lighting.\n";
$prompt .= "Clean layout, modern Web3 / crypto branding.\n\n";

$prompt .= "Main concept:\n$desc\n\n";

if ($projectName) {
    $prompt .= "Main headline text: '$projectName'. Large bold modern font.\n";
}

if ($ticker) {
    $prompt .= "Ticker symbol: '$ticker'. Display as stylish badge element.\n";
}

if ($primaryColor) {
    $prompt .= "Primary color palette: $primaryColor.\n";
}

if ($secondaryColor) {
    $prompt .= "Secondary accent color: $secondaryColor.\n";
}

if ($theme) {
    $prompt .= "Design theme/style: $theme.\n";
}

if ($techStack) {
    $prompt .= "Visual inspiration or references: $techStack.\n";
}

$prompt .= "\nMake composition balanced. Professional. No clutter. Suitable for landing page hero banner.";

/*
|--------------------------------------------------------------------------
| 4. CALL OPENAI IMAGE API
|--------------------------------------------------------------------------
*/

$payload = [
    "model" => "gpt-image-1",
    "prompt" => $prompt,
    "size" => "auto",   // Better quality wide image
    "n" => 1
];

$ch = curl_init('https://api.openai.com/v1/images/generations');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 90
]);

$result = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['error' => curl_error($ch)]);
    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($result, true);

/*
|--------------------------------------------------------------------------
| 5. ERROR HANDLING
|--------------------------------------------------------------------------
*/

if ($httpCode !== 200 || !isset($data['data'][0]['b64_json'])) {

    // Save full response for debugging
    file_put_contents(__DIR__ . '/debug.txt', print_r($data, true));

    echo json_encode([
        'error' => 'OpenAI API error',
        'status' => $httpCode,
        'response' => $data
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| 6. RETURN BASE64 IMAGE
|--------------------------------------------------------------------------
*/

echo json_encode([
    'image' => 'data:image/png;base64,' . $data['data'][0]['b64_json']
]);
