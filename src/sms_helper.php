<?php
require_once "paystack_config.php";

function send_sms($phone, $message) {
    $phone = preg_replace('/\D/', '', $phone);
    if (substr($phone, 0, 1) === "0") {
        $phone = "233" . substr($phone, 1);
    }

    $ch = curl_init("https://sms.arkesel.com/api/v2/sms/send");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            "api-key: " . ARKESEL_API_KEY,
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode([
            "sender" => ARKESEL_SENDER,
            "message" => $message,
            "recipients" => [$phone]
        ])
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
<?php
require_once "paystack_config.php";

function send_sms($phone, $message) {
    $phone = preg_replace('/\D/', '', $phone);
    if (substr($phone, 0, 1) === "0") {
        $phone = "233" . substr($phone, 1);
    }

    $ch = curl_init("https://sms.arkesel.com/api/v2/sms/send");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            "api-key: " . ARKESEL_API_KEY,
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode([
            "sender" => ARKESEL_SENDER,
            "message" => $message,
            "recipients" => [$phone]
        ])
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}
?>