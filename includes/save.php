<?php
session_start();
$userid = $_SESSION['userid'];

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Decode JSON plant array
$plantArray = json_decode($_POST['plantArray'], true);

if (is_array($plantArray)) {
    foreach ($plantArray as $plant) {
        $named = $plant['named'] ?? '';
        $scientificName = $plant['scientificName'] ?? '';

        if (!empty($named) && !empty($scientificName)) {
            // Insert plant
            $stmt = $conn->prepare("INSERT INTO userPlants (usersId, plant_named, plant_type) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $userid, $named, $scientificName);
            $stmt->execute();

            // Get inserted plant ID
            $plantId = $stmt->insert_id;
            $stmt->close();

            // --------------------
            // Call GPT for details
            // --------------------
            $apiKey = 'YOUR_OPENAI_KEY'; // <- replace with valid key
            $prompt = $scientificName . '. First value about care difficulty of the plant. Second value is about how wet the soil should get after each watering make sure the user will understand it. Third value about the amount of sun exposure of the plant. choose a value between the values of Low, Partial and High. Fourth value about the toxicity of the plant in max 3 words make sure to give detail of what the plant is toxic to in one value and make sure its in 3 words maximum. Fifth value about how often to water, give a number, no explanation, only numbers, one number no range. Write all values separated with commas. Only write the values and not the variables.';

            $url = 'https://api.openai.com/v1/completions';
            $headers = array(
                'Content-Type: application/json',
                'Authorization: ' . 'Bearer ' . $apiKey
            );

            $data = array(
                'model' => 'text-davinci-003',
                'prompt' => $prompt,
                'top_p' => 1,
                'temperature' => 0.5,
                'max_tokens' => 130
            );

            $options = array(
                'http' => array(
                    'method'  => 'POST',
                    'header'  => implode("\r\n", $headers),
                    'content' => json_encode($data)
                )
            );

            $context  = stream_context_create($options);
            $response = file_get_contents($url, false, $context);

            if ($response !== false) {
                $responseData = json_decode($response, true);
                $generatedText = trim($responseData['choices'][0]['text'] ?? '');

                $array = explode(',', $generatedText);

                if (count($array) >= 5) {
                    $careDiff = trim($array[0]);
                    $soil = trim($array[1]);
                    $sunExp = trim($array[2]);
                    $dangers = trim($array[3]);
                    $nextWatering = trim($array[4]);

                    $sql2 = "UPDATE userPlants 
                             SET care_diff = ?, sun_exp = ?, watering = ?, dangers = ?, next_watering = ? 
                             WHERE id = ?";
                    $stmt2 = $conn->prepare($sql2);
                    $stmt2->bind_param("sssssi", $careDiff, $soil, $sunExp, $dangers, $nextWatering, $plantId);
                    $stmt2->execute();
                    $stmt2->close();
                }
            }
        }
    }
}

mysqli_close($conn);

echo "Plants saved successfully";
