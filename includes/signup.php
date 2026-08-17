<?php
session_start();

require '../vendor/autoload.php';
require_once 'dbh.php';
require_once 'functions.php';
require_once 'mail.php';

function redirectToSignupError(string $error): void
{
    header("Location: ../index.php?error=$error");
    exit();
}

if (!isset($_POST['signup'])) {
    redirectToSignupError('invalidrequest');
}

$email = trim($_POST['email'] ?? '');
$name = trim($_POST['name'] ?? '');
$pwd = $_POST['pwd'] ?? '';

if (emptyInputSignup($name, $email, $pwd)) {
    redirectToSignupError('emptyinput');
}

if (invalidEmail($email)) {
    redirectToSignupError('invalidemail');
}

if (uidExists($conn, $email) !== false) {
    redirectToSignupError('emailtaken');
}

date_default_timezone_set('Asia/Baku');
$time = date('Y-m-d H:i:s');
$hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, usersEmail, password, created_at, last_login)
        VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql)) {
    error_log('Signup SQL prepare failed: ' . mysqli_error($conn));
    redirectToSignupError('stmtfailed');
}

mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $hashedPwd, $time, $time);

if (!mysqli_stmt_execute($stmt)) {
    error_log('Signup SQL execute failed: ' . mysqli_stmt_error($stmt));
    redirectToSignupError('signuperror');
}

$userId = mysqli_insert_id($conn);
$_SESSION['userid'] = $userId;
$_SESSION['useruid'] = $email;
$_SESSION['msg'] = sendWelcomeEmail($email, $name)
    ? 'Signup successful. Welcome email sent.'
    : 'Signup successful. Welcome email could not be sent.';

header('Location: ../pages/menu.php');
exit();
