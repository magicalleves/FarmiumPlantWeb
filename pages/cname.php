<?php

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");

$userid = $_SESSION['userid'];

$input = $_POST['input'];

$id = $_POST['id'];

$query = "UPDATE users SET username ='$input' WHERE id = $id";
$result = $conn->query($query);
$conn->close();
