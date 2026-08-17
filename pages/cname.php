<?php

require_once __DIR__ . "/../includes/dbh.php";

$userid = $_SESSION['userid'];

$input = $_POST['input'];

$id = $_POST['id'];

$query = "UPDATE users SET username ='$input' WHERE id = $id";
$result = $conn->query($query);
$conn->close();
