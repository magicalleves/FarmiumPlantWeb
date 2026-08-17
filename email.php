<?php

require 'vendor/autoload.php';
require_once 'includes/mail.php';

$testRecipient = 'no-reply@evagadz.com';
$mail = farmiumMailer();

try {
    $mail->addAddress($testRecipient);
    $mail->isHTML(true);
    $mail->Subject = 'Farmium email test';
    $mail->Body = '<p>Farmium SMTP is working.</p>';
    $mail->AltBody = 'Farmium SMTP is working.';
    $mail->send();

    echo 'Test email sent.';
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Test email failed: ' . $e->getMessage());
    echo 'Test email failed.';
}
