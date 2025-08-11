<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../config/dummy-payment.php';
requireLogin('user');

$database = new Database();
$db = $database->getConnection();

$order_id = $_GET['order_id'] ?? null;
$payment_id = $_GET['payment_id'] ?? null;
$signature = $_GET['signature'] ?? null;

if (!$order_id || !$payment_id) {
    redirect('order-status.php');
}

try {
    // Get order details
    $query = "SELECT * FROM service_orders WHERE id = ? AND user_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        redirect('order-status.php');
    }

    // For dummy payment, always consider it successful
    $success = true;

    if ($success) {
        // Update order status
        $query = "UPDATE service_orders SET 
                  status = 'completed_paid', 
                  payment_status = 'paid', 
                  razorpay_payment_id = ?, 
                  payment_date = NOW() 
                  WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$payment_id, $order_id]);

        $success = true;
    } else {
        $success = false;
        $error = "Payment verification failed.";
    }
} catch (Exception $e) {
    $success = false;
    $error = "Payment processing error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .success-animation {
            animation: successPulse 2s ease-in-out;
        }
        
        @keyframes successPulse {
            0% { transform: scale(0.5); opacity: 0; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--success-color);
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
        
        .payment-details {
            background: linear-gradient(135deg, #f8fff8, #e8f5e8);
            border: 2px solid var(--success-color);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin: 2rem 0;
        }
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #ddd;
        }
        
        .receipt-item:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--success-color);
        }
    </style>
</head>
<body>
    <?php include "Header.php" ?>

    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; position: relative;">
            <!-- Confetti Animation -->
            <div id="confetti-container"></div>
            
            <?php if ($success): ?>
            <div class="card text-center">
                <div class="success-animation" style="font-size: 5rem; color: var(--success-color); margin-bottom: 1rem;">✅</div>
                <h1 style="color: var(--success-color); margin-bottom: 1rem;">Payment Successful!</h1>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; color: var(--dark-text);">
                    🎉 Congratulations! Your payment has been processed successfully.
                </p>
                
                <!-- Payment Receipt -->
                <div class="payment-details">
                    <h3 style="color: var(--success-color); margin-bottom: 1.5rem; text-align: center;">
                        📄 Payment Receipt
                    </h3>
                    
                    <div class="receipt-item">
                        <span>Order ID:</span>
                        <span>#<?php echo $order_id; ?></span>
                    </div>
                    <div class="receipt-item">
                        <span>Payment ID:</span>
                        <span><?php echo htmlspecialchars($payment_id); ?></span>
                    </div>
                    <div class="receipt-item">
                        <span>Service:</span>
                        <span><?php echo htmlspecialchars($order['service_type']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <span>Payment Method:</span>
                        <span>💳 Card Payment</span>
                    </div>
                    <div class="receipt-item">
                        <span>Payment Date:</span>
                        <span><?php echo date('M d, Y H:i'); ?></span>
                    </div>
                    <div class="receipt-item">
                        <span>Amount Paid:</span>
                        <span>₹<?php echo number_format($order['service_amount'], 2); ?></span>
                    </div>
                </div>

                <!-- Success Message -->
                <div style="background: #d4edda; padding: 1.5rem; border-radius: var(--border-radius); margin: 2rem 0; border: 1px solid #c3e6cb;">
                    <h4 style="color: #155724; margin-bottom: 1rem;">🎯 What's Next?</h4>
                    <ul style="text-align: left; color: #155724; margin: 0; padding-left: 1.5rem;">
                        <li>Your service order is now complete</li>
                        <li>You will receive a confirmation email shortly</li>
                        <li>The engineer has been notified of the payment</li>
                        <li>You can download the receipt from your order history</li>
                    </ul>
                </div>

                <div class="d-flex gap-1 justify-center" style="flex-wrap: wrap;">
                    <a href="order-status.php" class="btn btn-primary">📋 View Orders</a>
                    <a href="dashboard.php" class="btn btn-success">🔧 Book Another Service</a>
                    <button onclick="window.print()" class="btn btn-outline">🖨️ Print Receipt</button>
                </div>
            </div>
            <?php else: ?>
            <div class="card text-center">
                <div style="font-size: 4rem; color: var(--accent-color); margin-bottom: 1rem;">❌</div>
                <h2 style="color: var(--accent-color); margin-bottom: 1rem;">Payment Failed</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem;"><?php echo $error ?? 'Payment could not be processed. Please try again.'; ?></p>
                
                <div class="d-flex gap-1 justify-center">
                    <a href="payment.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary">Try Again</a>
                    <a href="order-status.php" class="btn btn-outline">Back to Orders</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Create confetti animation
        function createConfetti() {
            const colors = ['#27ae60', '#3498db', '#f39c12', '#e74c3c', '#9b59b6'];
            const confettiContainer = document.getElementById('confetti-container');
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 3 + 's';
                confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
                confettiContainer.appendChild(confetti);
            }
            
            // Remove confetti after animation
            setTimeout(() => {
                confettiContainer.innerHTML = '';
            }, 5000);
        }

        // Start confetti animation if payment was successful
        <?php if ($success): ?>
        createConfetti();
        <?php endif; ?>

        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
