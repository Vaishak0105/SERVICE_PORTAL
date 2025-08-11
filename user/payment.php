<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('user');

$database = new Database();
$db = $database->getConnection();

$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    redirect('order-status.php');
}

// Get order and payment details
$query = "SELECT so.*, se.name as engineer_name, se.email as engineer_email, u.name as user_name, u.email as user_email, u.phone as user_phone
          FROM service_orders so 
          JOIN service_engineers se ON so.engineer_id = se.id 
          JOIN users u ON so.user_id = u.id
          WHERE so.id = ? AND so.user_id = ? AND so.status = 'completed_unpaid'";
$stmt = $db->prepare($query);
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    redirect('order-status.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .payment-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .payment-header {
            background: linear-gradient(135deg, var(--success-color), #2ecc71);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .payment-method {
            border: 2px solid #ddd;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .payment-method:hover {
            border-color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }
        
        .payment-method.selected {
            border-color: var(--success-color);
            background: #f8fff8;
        }
        
        .payment-method-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .payment-form {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .card-input-group {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 1rem;
        }
        
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        
        .security-badge {
            padding: 0.5rem 1rem;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            font-size: 0.9rem;
            color: var(--dark-text);
        }
        
        .processing-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .processing-content {
            background: white;
            padding: 3rem;
            border-radius: var(--border-radius);
            text-align: center;
            max-width: 400px;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .card-input-group {
                grid-template-columns: 1fr;
            }
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
     <?php include "Header.php" ?>

    <div class="container">
        <div class="payment-container">
            <!-- Payment Header -->
            <div class="payment-header">
                <h1 style="margin-bottom: 0.5rem;">💳 Secure Payment</h1>
                <p style="opacity: 0.9; font-size: 1.1rem;">Complete your service payment</p>
                <div style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                    ₹<?php echo number_format($order['service_amount'], 2); ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📋 Order Summary</h3>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                        <p><strong>Service:</strong> <?php echo htmlspecialchars($order['service_type']); ?></p>
                        <p><strong>Engineer:</strong> <?php echo htmlspecialchars($order['engineer_name']); ?></p>
                        <p><strong>Service Date:</strong> <?php echo date('M d, Y', strtotime($order['service_date'])); ?></p>
                    </div>
                    <div>
                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></p>
                        <p><strong>Amount:</strong> <span style="color: var(--success-color); font-weight: bold;">₹<?php echo number_format($order['service_amount'], 2); ?></span></p>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">💳 Choose Payment Method</h3>
                </div>
                
                <div class="payment-methods">
                    <div class="payment-method selected" data-method="card">
                        <div class="payment-method-icon">💳</div>
                        <h4>Credit/Debit Card</h4>
                        <p>Visa, Mastercard, RuPay</p>
                    </div>
                    <div class="payment-method" data-method="upi">
                        <div class="payment-method-icon">📱</div>
                        <h4>UPI</h4>
                        <p>PhonePe, GPay, Paytm</p>
                    </div>
                    <div class="payment-method" data-method="netbanking">
                        <div class="payment-method-icon">🏦</div>
                        <h4>Net Banking</h4>
                        <p>All major banks</p>
                    </div>
                    <div class="payment-method" data-method="wallet">
                        <div class="payment-method-icon">💰</div>
                        <h4>Wallet</h4>
                        <p>Paytm, PhonePe, Amazon Pay</p>
                    </div>
                </div>
            </div>

            <!-- Payment Forms -->
            <div id="cardForm" class="payment-form">
                <h4 style="margin-bottom: 1.5rem; color: var(--primary-color);">💳 Card Details</h4>
                <form id="paymentForm">
                    <div class="form-group">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" id="cardNumber">
                    </div>
                    
                    <div class="card-input-group">
                        <div class="form-group">
                            <label class="form-label">Cardholder Name</label>
                            <input type="text" class="form-control" placeholder="John Doe" value="<?php echo htmlspecialchars($order['user_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expiry Date</label>
                            <input type="text" class="form-control" placeholder="MM/YY" maxlength="5" id="expiryDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CVV</label>
                            <input type="text" class="form-control" placeholder="123" maxlength="3" id="cvv">
                        </div>
                    </div>
                </form>
            </div>

            <div id="upiForm" class="payment-form" style="display: none;">
                <h4 style="margin-bottom: 1.5rem; color: var(--primary-color);">📱 UPI Payment</h4>
                <div class="form-group">
                    <label class="form-label">UPI ID</label>
                    <input type="text" class="form-control" placeholder="yourname@upi">
                </div>
                <div class="text-center" style="margin: 2rem 0;">
                    <p>OR</p>
                    <div style="background: #f8f9fa; padding: 2rem; border-radius: var(--border-radius);">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">📱</div>
                        <p>Scan QR Code with any UPI app</p>
                        <div style="width: 150px; height: 150px; background: #ddd; margin: 1rem auto; border-radius: var(--border-radius); display: flex; align-items: center; justify-content: center;">
                            QR Code
                        </div>
                    </div>
                </div>
            </div>

            <div id="netbankingForm" class="payment-form" style="display: none;">
                <h4 style="margin-bottom: 1.5rem; color: var(--primary-color);">🏦 Net Banking</h4>
                <div class="form-group">
                    <label class="form-label">Select Your Bank</label>
                    <select class="form-control">
                        <option>Choose your bank</option>
                        <option>State Bank of India</option>
                        <option>HDFC Bank</option>
                        <option>ICICI Bank</option>
                        <option>Axis Bank</option>
                        <option>Punjab National Bank</option>
                        <option>Bank of Baroda</option>
                        <option>Canara Bank</option>
                        <option>Other Banks</option>
                    </select>
                </div>
            </div>

            <div id="walletForm" class="payment-form" style="display: none;">
                <h4 style="margin-bottom: 1.5rem; color: var(--primary-color);">💰 Wallet Payment</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                    <div class="payment-method" style="margin: 0;">
                        <div class="payment-method-icon">📱</div>
                        <h5>Paytm</h5>
                    </div>
                    <div class="payment-method" style="margin: 0;">
                        <div class="payment-method-icon">💳</div>
                        <h5>PhonePe</h5>
                    </div>
                    <div class="payment-method" style="margin: 0;">
                        <div class="payment-method-icon">🛒</div>
                        <h5>Amazon Pay</h5>
                    </div>
                    <div class="payment-method" style="margin: 0;">
                        <div class="payment-method-icon">💰</div>
                        <h5>Mobikwik</h5>
                    </div>
                </div>
            </div>

            <!-- Payment Button -->
            <div class="text-center" style="margin: 2rem 0;">
                <button id="payButton" class="btn btn-success" style="font-size: 1.3rem; padding: 1rem 3rem;">
                    🔒 Pay ₹<?php echo number_format($order['service_amount'], 2); ?>
                </button>
                <br><br>
                <a href="order-status.php" class="btn btn-outline">← Back to Orders</a>
            </div>

            <!-- Security Badges -->
            <div class="security-badges">
                <div class="security-badge">🔒 SSL Encrypted</div>
                <div class="security-badge">🛡️ Secure Payment</div>
                <div class="security-badge">✅ PCI Compliant</div>
                <div class="security-badge">🏦 Bank Grade Security</div>
            </div>
        </div>
    </div>

    <!-- Processing Overlay -->
    <div id="processingOverlay" class="processing-overlay">
        <div class="processing-content">
            <div class="spinner"></div>
            <h3>Processing Payment...</h3>
            <p>Please wait while we process your payment securely.</p>
            <p style="color: var(--light-text); font-size: 0.9rem;">Do not refresh or close this page.</p>
        </div>
    </div>

    <script>
        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all methods
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                
                // Add selected class to clicked method
                this.classList.add('selected');
                
                // Hide all forms
                document.querySelectorAll('.payment-form').forEach(form => form.style.display = 'none');
                
                // Show selected form
                const selectedMethod = this.dataset.method;
                document.getElementById(selectedMethod + 'Form').style.display = 'block';
            });
        });

        // Card number formatting
        document.getElementById('cardNumber').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Expiry date formatting
        document.getElementById('expiryDate').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV validation
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // Payment processing
        document.getElementById('payButton').addEventListener('click', function() {
            // Show processing overlay
            document.getElementById('processingOverlay').style.display = 'flex';
            
            // Simulate payment processing
            setTimeout(function() {
                // Randomly determine success or failure (90% success rate)
                const success = Math.random() < 0.9;
                
                if (success) {
                    const paymentId = 'PAY_' + Date.now() + '_' + Math.floor(Math.random() * 1000000);
                    window.location.href = 'payment-success.php?order_id=<?php echo $order['id']; ?>&payment_id=' + paymentId + '&signature=dummy_signature';
                } else {
                    window.location.href = 'payment-failed.php?order_id=<?php echo $order['id']; ?>';
                }
            }, 3000); // 3 second delay to simulate processing
        });

        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
