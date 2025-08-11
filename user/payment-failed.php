<?php
require_once '../config/config.php';
requireLogin('user');

$order_id = $_GET['order_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .failure-animation {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .troubleshoot-card {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin: 2rem 0;
        }
        
        .help-steps {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>
     <?php include "Header.php" ?>
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="card text-center">
                <div class="failure-animation" style="font-size: 5rem; color: var(--accent-color); margin-bottom: 1rem;">❌</div>
                <h1 style="color: var(--accent-color); margin-bottom: 1rem;">Payment Failed</h1>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; color: var(--dark-text);">
                    😔 We're sorry, but your payment could not be processed at this time.
                </p>
                
                <!-- Common Reasons -->
                <div class="troubleshoot-card">
                    <h4 style="color: #856404; margin-bottom: 1rem;">🤔 Common Reasons for Payment Failure:</h4>
                    <ul style="text-align: left; color: #856404; margin: 0; padding-left: 1.5rem;">
                        <li>Insufficient account balance</li>
                        <li>Incorrect card details or expired card</li>
                        <li>Network connectivity issues</li>
                        <li>Bank server temporarily unavailable</li>
                        <li>Transaction limit exceeded</li>
                        <li>Card blocked by bank for security reasons</li>
                    </ul>
                </div>

                <!-- Help Steps -->
                <div class="help-steps">
                    <h4 style="color: var(--primary-color); margin-bottom: 1rem;">💡 What You Can Do:</h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
                        <div>
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">💳</div>
                            <h5>Check Card Details</h5>
                            <p style="font-size: 0.9rem;">Verify card number, expiry date, and CVV</p>
                        </div>
                        <div>
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">💰</div>
                            <h5>Check Balance</h5>
                            <p style="font-size: 0.9rem;">Ensure sufficient funds in your account</p>
                        </div>
                        <div>
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📱</div>
                            <h5>Try Different Method</h5>
                            <p style="font-size: 0.9rem;">Use UPI, Net Banking, or another card</p>
                        </div>
                        <div>
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏦</div>
                            <h5>Contact Bank</h5>
                            <p style="font-size: 0.9rem;">Call your bank if issue persists</p>
                        </div>
                    </div>
                </div>

                <!-- Support Information -->
                <div style="background: #e8f4fd; padding: 1.5rem; border-radius: var(--border-radius); margin: 2rem 0; border: 1px solid #bee5eb;">
                    <h4 style="color: #0c5460; margin-bottom: 1rem;">🆘 Need Help?</h4>
                    <p style="color: #0c5460; margin-bottom: 1rem;">Our support team is here to help you complete your payment.</p>
                    <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem;">📧</div>
                            <small>support@serviceportal.com</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem;">📞</div>
                            <small>+91 1800-123-4567</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem;">💬</div>
                            <small>Live Chat Available</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-1 justify-center" style="flex-wrap: wrap;">
                    <?php if ($order_id): ?>
                    <a href="payment.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary">🔄 Try Again</a>
                    <?php endif; ?>
                    <a href="order-status.php" class="btn btn-success">📋 Back to Orders</a>
                    <a href="dashboard.php" class="btn btn-outline">🏠 Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
