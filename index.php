<?php

class SonicPesaPayment
{
    private $apiKey;
    private $apiUrl = "https://sonicpesa.com/api/payment/create";

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function createPayment($phone, $amount, $name, $email)
    {
        $paymentData = [
            "phone"  => $phone,
            "amount" => $amount,
            "name"   => $name,
            "email"  => $email,
        ];

        $headers = [
            "Content-Type: application/json",
            "Authorization: Bearer {$this->apiKey}",
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($paymentData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            echo "❌ Request Error: " . curl_error($ch);
        } else {
            if ($httpCode >= 200 && $httpCode < 300) {
                echo "Payment created successfully: " . $response;
            } else {
                echo "❌ API Error: " . $response;
            }
        }

        curl_close($ch);
    }
}

// Usage
$apiKey = "pk_YOUR_API_KEY";
$payment = new SonicPesaPayment($apiKey);
$payment->createPayment(
    "255657779003",
    5000,
    "Benjamini Omary",
    "sam@gmail.com"
);
