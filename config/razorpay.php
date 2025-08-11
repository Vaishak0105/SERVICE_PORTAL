<?php
require_once 'config.php';

class RazorpayHelper {
    private $keyId;
    private $keySecret;
    
    public function __construct() {
        $this->keyId = RAZORPAY_KEY_ID;
        $this->keySecret = RAZORPAY_KEY_SECRET;
    }
    
    public function createOrder($amount, $currency = 'INR', $receipt = null) {
        $url = 'https://api.razorpay.com/v1/orders';
        
        $data = [
            'amount' => $amount * 100, // Amount in paise
            'currency' => $currency,
            'receipt' => $receipt ?: generateOrderId()
        ];
        
        $response = $this->makeRequest($url, $data);
        return $response;
    }
    
    public function verifyPayment($razorpayOrderId, $razorpayPaymentId, $razorpaySignature) {
        $body = $razorpayOrderId . "|" . $razorpayPaymentId;
        $expectedSignature = hash_hmac('sha256', $body, $this->keySecret);
        
        return hash_equals($expectedSignature, $razorpaySignature);
    }
    
    private function makeRequest($url, $data) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_USERPWD, $this->keyId . ':' . $this->keySecret);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return json_decode($response, true);
        }
        
        return false;
    }
}
?>
