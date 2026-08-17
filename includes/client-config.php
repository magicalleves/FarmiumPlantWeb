<?php

header('Content-Type: application/json');

$config = require __DIR__ . '/config.local.php';

echo json_encode([
    'plantIdApiKey' => $config['plant_id']['api_key'] ?? '',
]);
