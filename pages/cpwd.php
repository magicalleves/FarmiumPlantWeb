<?php

require_once __DIR__ . "/../includes/dbh.php";

$userid = $_SESSION['userid'];

$input = $_POST['input'];

$id = $_POST['id'];

$hashedPwd = password_hash($input, PASSWORD_DEFAULT);


$query = "UPDATE users SET password ='$hashedPwd' WHERE id = $id";
$result = $conn->query($query);
$conn->close();
