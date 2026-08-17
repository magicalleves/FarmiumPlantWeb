<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

function farmiumMailer(): PHPMailer
{
    $config = require __DIR__ . '/config.local.php';
    $mailConfig = $config['mail'];
    $mail = new PHPMailer(true);

    $mail->SMTPDebug = SMTP::DEBUG_OFF;
    $mail->isSMTP();
    $mail->Host = $mailConfig['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $mailConfig['username'];
    $mail->Password = $mailConfig['password'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = $mailConfig['port'];
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);

    return $mail;
}

function sendWelcomeEmail(string $email, string $name): bool
{
    $mail = farmiumMailer();

    try {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Farmium';
        $mail->Body = "
            <h2>Welcome to Farmium, {$safeName}!</h2>
            <p>Your account is ready. You can now add your plants, track watering, and keep an eye on their health from one place.</p>
            <p>Thanks for joining Farmium. We are happy to have you here.</p>
        ";
        $mail->AltBody = "Welcome to Farmium, {$name}! Your account is ready. You can now add your plants, track watering, and keep an eye on their health from one place.";

        return $mail->send();
    } catch (Throwable $e) {
        error_log('Welcome email failed: ' . $e->getMessage());
        return false;
    }
}

function sendPasswordResetEmail(string $email, string $temporaryPassword): bool
{
    $mail = farmiumMailer();

    try {
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your Farmium temporary password';
        $mail->Body = "
            <h2>Password reset</h2>
            <p>Here is your temporary password:</p>
            <p><strong>{$temporaryPassword}</strong></p>
            <p>Please reset your password in Farmium settings after you log in.</p>
        ";
        $mail->AltBody = "Here is your Farmium temporary password: {$temporaryPassword}. Please reset your password in Farmium settings after you log in.";

        return $mail->send();
    } catch (Throwable $e) {
        error_log('Password reset email failed: ' . $e->getMessage());
        return false;
    }
}
