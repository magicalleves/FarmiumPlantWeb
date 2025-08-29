<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $pwd = $_POST["pwd"];

    // ✅ Correct datetime format for MySQL
    $current_time = date('Y-m-d H:i:s');

    require_once 'dbh.php';
    require_once 'functions.php';

    if (emptyInputLogin($email, $pwd) !== false) {
        header("location: ../index.php?error=emptyinput");
        exit();
    }

    $quer = "UPDATE users SET last_login = '$current_time' WHERE usersEmail = '$email'";
    $resu = $conn->query($quer);

    if (!$resu) {
        die("Query failed: " . $conn->error);
    }

    loginUser($conn, $email, $pwd);
}
