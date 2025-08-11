<?php
require_once 'config.php';

class DummyPaymentHelper {
    
    public function createOrder($amount, $currency = 'INR', $receipt = null) {
        // Simulate order creation
        return [
            'id' => 'order_' . time() . '_' . rand(1000, 9999),
            'amount' => $amount * 100, // Amount in paise
            'currency' => $currency,
            'receipt' => $receipt ?: generateOrderId(),
            'status' => 'created'
        ];
    }
    
    public function processPayment($orderId, $paymentMethod = 'card') {
        // Simulate payment processing
        $success = simulatePayment();
        
        if ($success) {
            return [
                'success' => true,
                'payment_id' => generatePaymentId(),
                'status' => 'captured',
                'method' => $paymentMethod
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Payment failed due to insufficient funds or network error',
                'status' => 'failed'
            ];
        }
    }
    
    public function verifyPayment($orderId, $paymentId, $signature = null) {
        // Always return true for dummy payments
        return true;
    }
}
?>
