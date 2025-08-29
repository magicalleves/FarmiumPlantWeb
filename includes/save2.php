<?php
session_start();
$userid = $_SESSION['userid'];

if (!isset($userid)) {
    die("User not logged in.");
}

// Database connection
$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
if (!$conn) die("DB connection failed: " . mysqli_connect_error());

// Get the plant type for this user (first plant)
$result = mysqli_query($conn, "SELECT plant_type FROM userPlants WHERE usersId = $userid LIMIT 1");
if (!$result || mysqli_num_rows($result) == 0) {
    die("No plant found for this user.");
}
$row = mysqli_fetch_assoc($result);
$plantType = $row['plant_type'];

// OpenAI API key
$apiKey = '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'; // Replace with your new GPT API key

// Prompt to send to GPT
$prompt = $plantType . '. First value: care difficulty. Second: soil wetness (make user understand). Third: sun exposure (Low, Partial, High). Fourth: toxicity in max 3 words (detail what it is toxic to). Fifth: watering frequency per week in days only. Separate all values with commas.';

// Use OpenAI Responses API (GPT-5)
$data = [
    "model" => "gpt-5",
    "input" => $prompt
];

$ch = curl_init("https://api.openai.com/v1/responses");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
if (!$response) {
    die("OpenAI API request failed: " . curl_error($ch));
}

curl_close($ch);

// Decode API response
$responseData = json_decode($response, true);

// Extract GPT output safely
$generatedText = '';
if (isset($responseData['output'][1]['content'][0]['text'])) {
    $generatedText = $responseData['output'][1]['content'][0]['text'];
} else {
    die("No output from GPT API. Full response: " . json_encode($responseData));
}

echo $generatedText; // "Easy, evenly moist not soggy, High, Non-toxic to pets, 1-2"


// Parse values
$array = array_map('trim', explode(',', $generatedText));
for ($i = 0; $i < 5; $i++) if (!isset($array[$i])) $array[$i] = '';

// Ensure watering frequency is numeric for next_watering calculation
$wateringDays = is_numeric($array[4]) ? intval($array[4]) : 7; // default 7 days
$nextWatering = date('Y-m-d', strtotime("+$wateringDays days"));

// Update userPlants table
$sql2 = "UPDATE userPlants SET 
    care_diff = '" . mysqli_real_escape_string($conn, $array[0]) . "',
    sun_exp = '" . mysqli_real_escape_string($conn, $array[2]) . "',
    watering = $wateringDays,
    dangers = '" . mysqli_real_escape_string($conn, $array[3]) . "',
    next_watering = '$nextWatering'
    WHERE usersId = $userid";

if (!mysqli_query($conn, $sql2)) {
    die("SQL update failed: " . mysqli_error($conn));
}

mysqli_close($conn);

// Redirect to menu
header("Location: ../pages/menu.php");
exit();
