<?php
require_once __DIR__ . '/../config/notification.php';

class SMS
{
    public function normalizePhone($phone)
    {
        $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

        // Nigeria fallback
        if (preg_match('/^0\d{10}$/', $phone)) {
            $phone = '+234' . substr($phone, 1);
        }

        if (!preg_match('/^\+[1-9]\d{7,14}$/', $phone)) {
            return false;
        }

        return $phone;
    }

    // public function sendSMS($phone, $message)
    // {
    //     $payload = [
    //         "to" => $phone,
    //         "from" => TERMII_SENDER_ID,
    //         "sms" => $message,
    //         "type" => "plain",
    //         "channel" => "generic",
    //         "api_key" => TERMII_API_KEY
    //     ];

    //     $ch = curl_init("https://api.ng.termii.com/api/sms/send");
    //     curl_setopt_array($ch, [
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_POSTFIELDS => json_encode($payload),
    //         CURLOPT_HTTPHEADER => ["Content-Type: application/json"]
    //     ]);

    //     curl_exec($ch);
    //     curl_close($ch);
    // }
    
    public function sendSMS($phone, $message)
    {
        $payload = [
            "to" => $phone,
            "from" => TERMII_SENDER_ID,
            "sms" => $message,
            "type" => "plain",
            "channel" => "generic",
            "api_key" => TERMII_API_KEY
        ];

        $ch = curl_init("https://api.ng.termii.com/api/sms/send");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"]
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            file_put_contents(
                __DIR__ . '/../otp_log.txt',
                "SMS ERROR: " . curl_error($ch) . PHP_EOL,
                FILE_APPEND
            );
            curl_close($ch);
            return false;
        }

        curl_close($ch);

        file_put_contents(
            __DIR__ . '/../otp_log.txt',
            "SENT TO {$phone}: {$message} | RESPONSE: {$response}" . PHP_EOL,
            FILE_APPEND
        );

        return true;
    }


    public function sendOTP($phone, $otp)
    {
        $this->sendSMS($phone, "Your Feshua Bukka OTP is $otp. Valid for 5 minutes.");
    }
}
