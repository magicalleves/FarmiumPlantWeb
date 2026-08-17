<?php
session_start();
require_once __DIR__ . "/dbh.php";

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$userid = $_SESSION['userid'];
$date = date("Y-m-d");

$query = "UPDATE userPlants SET lastWatered='$date' WHERE UsersId=$userid";

if (!mysqli_query($conn, $query)) {
    echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);

header('Location: ../pages/menu.php');
exit;
