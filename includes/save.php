<?php

session_start();
require_once 'dbh.php';

if (!isset($_SESSION['userid'])) {
    http_response_code(401);
    echo 'Please log in first.';
    exit();
}

$plantArray = json_decode($_POST['plantArray'] ?? '', true);

if (!is_array($plantArray)) {
    http_response_code(400);
    echo 'Invalid plant data.';
    exit();
}

$stmt = mysqli_prepare($conn, 'INSERT INTO userPlants (usersId, plant_named, plant_type) VALUES (?, ?, ?)');

if (!$stmt) {
    http_response_code(500);
    error_log('Plant insert prepare failed: ' . mysqli_error($conn));
    echo 'Could not save plant.';
    exit();
}

$savedCount = 0;
$userId = (int) $_SESSION['userid'];

foreach ($plantArray as $plant) {
    $named = trim($plant['named'] ?? '');
    $scientificName = trim($plant['scientificName'] ?? '');

    if ($named === '' || $scientificName === '') {
        continue;
    }

    mysqli_stmt_bind_param($stmt, 'iss', $userId, $named, $scientificName);

    if (mysqli_stmt_execute($stmt)) {
        $savedCount++;
    }
}

if ($savedCount < 1) {
    http_response_code(400);
    echo 'No valid plants were saved.';
    exit();
}

echo 'Plants saved successfully.';
