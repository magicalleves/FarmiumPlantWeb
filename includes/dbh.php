<?php

function farmiumDbConnection(): mysqli
{
    $config = require __DIR__ . '/config.local.php';
    $dbConfig = $config['database'];

    $connection = mysqli_connect(
        $dbConfig['host'],
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['name']
    );

    if (!$connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    return $connection;
}

$conn = farmiumDbConnection();
