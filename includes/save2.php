<?php

session_start();
require_once 'dbh.php';

if (!isset($_SESSION['userid'])) {
    die('User not logged in.');
}

$userId = (int) $_SESSION['userid'];
$result = mysqli_query($conn, "SELECT plant_type FROM userPlants WHERE usersId = $userId ORDER BY id DESC LIMIT 1");

if (!$result || mysqli_num_rows($result) === 0) {
    die('No plant found for this user.');
}

$row = mysqli_fetch_assoc($result);
$plantType = $row['plant_type'];
$config = require __DIR__ . '/config.local.php';
$apiKey = $config['openai']['api_key'] ?? '';

function defaultPlantDetails(): array
{
    return ['Medium', 'Water when top soil is dry', 'Partial', 'Check before handling', 7];
}

function extractOpenAIText(array $responseData): string
{
    if (isset($responseData['output_text'])) {
        return trim($responseData['output_text']);
    }

    foreach ($responseData['output'] ?? [] as $output) {
        foreach ($output['content'] ?? [] as $content) {
            if (isset($content['text'])) {
                return trim($content['text']);
            }
        }
    }

    return '';
}

function fetchPlantDetails(string $plantType, string $apiKey): array
{
    $prompt = $plantType . '. Return exactly 5 comma-separated values and nothing else: care difficulty, soil wetness after watering, sun exposure as Low or Partial or High, toxicity in max 3 words, watering frequency in days as one number.';

    $payload = [
        'model' => 'gpt-4o-mini',
        'input' => $prompt,
        'temperature' => 0.2,
        'max_output_tokens' => 120,
    ];

    $ch = curl_init('https://api.openai.com/v1/responses');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        error_log('OpenAI plant details failed: ' . ($curlError ?: $response));
        return defaultPlantDetails();
    }

    $responseData = json_decode($response, true);
    $generatedText = is_array($responseData) ? extractOpenAIText($responseData) : '';
    $parts = array_map('trim', explode(',', $generatedText));

    if (count($parts) < 5) {
        error_log('OpenAI plant details had unexpected format: ' . $generatedText);
        return defaultPlantDetails();
    }

    $wateringDays = preg_replace('/[^0-9]/', '', $parts[4]);

    return [
        $parts[0],
        $parts[1],
        $parts[2],
        $parts[3],
        $wateringDays !== '' ? max(1, (int) $wateringDays) : 7,
    ];
}

[$careDiff, $soilWetness, $sunExp, $dangers, $wateringDays] = fetchPlantDetails($plantType, $apiKey);
$nextWatering = date('Y-m-d', strtotime("+$wateringDays days"));

$stmt = mysqli_prepare(
    $conn,
    'UPDATE userPlants
     SET care_diff = ?, sun_exp = ?, watering = ?, dangers = ?, next_watering = ?
     WHERE usersId = ?'
);

if (!$stmt) {
    die('SQL prepare failed: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'ssissi', $careDiff, $sunExp, $wateringDays, $dangers, $nextWatering, $userId);

if (!mysqli_stmt_execute($stmt)) {
    die('SQL update failed: ' . mysqli_stmt_error($stmt));
}

header('Location: ../pages/menu.php');
exit();
