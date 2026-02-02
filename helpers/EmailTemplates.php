<?php
require_once __DIR__ . '/Mailer.php';

function sendVerificationEmail($email, $name, $token)
{
    $link = BASE_URL . "index.php?page=verify_email&token=$token";

    $body = "
        <h3>Hello $name</h3>
        <p>Please verify your email address:</p>
        <p><a href='$link'>Verify Account</a></p>
        <p>This link expires in 24 hours.</p>
    ";

    return sendMail(
        $email,
        $name,
        'Email Verification – Feshua Bukka',
        $body
    );
}
