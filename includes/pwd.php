<?php

require '../vendor/autoload.php';
require_once 'dbh.php';
require_once 'mail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please enter a valid email address.';
    exit();
}

$temporaryPassword = bin2hex(random_bytes(4));
$hashedPassword = password_hash($temporaryPassword, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE usersEmail = ?');

if (!$stmt) {
    http_response_code(500);
    error_log('Password reset prepare failed: ' . mysqli_error($conn));
    echo 'Password reset failed.';
    exit();
}

mysqli_stmt_bind_param($stmt, 'ss', $hashedPassword, $email);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) < 1) {
    http_response_code(404);
    echo 'No account was found for that email address.';
    exit();
}

if (!sendPasswordResetEmail($email, $temporaryPassword)) {
    http_response_code(500);
    echo 'Password was reset, but the email could not be sent.';
    exit();
}

echo 'Password reset email sent.';
