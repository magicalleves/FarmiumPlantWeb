<?php
// Start session to carry messages
session_start();

// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require '../vendor/autoload.php';

if (isset($_POST["signup"])) {
    $email = $_POST["email"];
    $name  = $_POST["name"];
    $pwd   = $_POST["pwd"];

    date_default_timezone_set("Asia/Baku");
    $time = date('Y-m-d H:i:s');

    require_once 'dbh.php';
    require_once 'functions.php';

    // ✅ Check if email already exists
    if (uidExists($conn, $email) !== false) {
        header("location: ../index.php?error=emailtaken");
        exit();
    }

    if (invalidEmail($email) !== false) {
        header("location: ../index.php?error=invalidemail");
        exit();
    }

    // ✅ Hash password before saving
    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

    // ✅ Insert new user into DB
    $sql = "INSERT INTO users (username, usersEmail, password, created_at, last_login) 
            VALUES (?, ?, ?, ?, NULL)";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        die("SQL error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashedPwd, $time);
    mysqli_stmt_execute($stmt);

    // ✅ Send notification email
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug  = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'no-reply@evagadz.com';
        $mail->Password   = 'Farmium123!';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('no-reply@evagadz.com', 'Farmium Plant Tracking App');
        $mail->addAddress('eva.gadzhieva@gmail.com', 'Eva Gadzhieva');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New User Signup';
        $mail->Body    = $name . ' just signed up with email ' . $email . '!';
        $mail->AltBody = $name . ' just signed up with email ' . $email . '!';

        $mail->send();
        $_SESSION['msg'] = "Signup successful! Notification email sent.";
    } catch (Exception $e) {
        $_SESSION['msg'] = "Signup successful, but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    // ✅ Redirect to menu page
    header("Location: ../pages/menu.php");
    exit();
} else {
    header("location: ../index.php");
    exit();
}
