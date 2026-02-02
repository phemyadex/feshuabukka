<?php
function generate_otp($length=6){
    return str_pad(rand(0, pow(10,$length)-1), $length, '0', STR_PAD_LEFT);
}

function send_sms_otp($phone, $otp){
    file_put_contents("otp_log.txt", "Phone: $phone, OTP: $otp\n", FILE_APPEND);
    return true;
}

function send_email_verification($email, $token){
    $subject = "Feshua Bukka Email Verification";
    $link = BASE_URL."index.php?page=verify_email&token=$token";
    $message = "Click to verify your email: $link";
    mail($email, $subject, $message);
}
function normalizePhone($phone)
{
    // Remove spaces, dashes, brackets
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

    // If starts with 0, assume Nigeria (+234)
    if (preg_match('/^0\d{10}$/', $phone)) {
        $phone = '+234' . substr($phone, 1);
    }

    // Ensure E.164 format
    if (!preg_match('/^\+[1-9]\d{7,14}$/', $phone)) {
        return false;
    }

    return $phone;
}
