<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('user');

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle payment initiation
if ($_POST && isset($_POST['pay_order'])) {
    $order_id = $_POST['order_id'];
    
    try {
        // Get order details
        $query = "SELECT so.*, se.name as engineer_name 
                  FROM service_orders so 
                  JOIN service_engineers se ON so.engineer_id = se.id 
                  WHERE so.id = ? AND so.user_id = ? AND so.status = 'completed_unpaid'";
        $stmt = $db->prepare($query);
        $stmt->execute([$order_id, $_SESSION['user_id']]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            // Create dummy order ID
            $dummy_order_id = 'order_' . time() . '_' . rand(1000, 9999);
            
            // Update order with dummy order id
            $query = "UPDATE service_orders SET razorpay_order_id = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$dummy_order_id, $order_id]);
            
            // Redirect to payment page
            header("Location: payment.php?order_id=" . $order_id);
            exit();
        } else {
            $error = "Order not found or not eligible for payment.";
        }
    } catch (Exception $e) {
        $error = "Payment initiation failed: " . $e->getMessage();
    }
}

// Get user's orders
$query = "SELECT so.*, se.name as engineer_name, se.email as engineer_email, se.mobile as engineer_mobile, se.location as engineer_location
          FROM service_orders so 
          JOIN service_engineers se ON so.engineer_id = se.id 
          WHERE so.user_id = ? 
          ORDER BY so.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "Header.php" ?>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Your Service Orders</h2>
                <p>Track the status of your service requests</p>
            </div>

            <?php if ($error): ?>
                <div class="notification notification-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="notification notification-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (empty($orders)): ?>
                <div class="text-center" style="padding: 3rem;">
                    <!-- <div style="font-size: 4rem; margin-bottom: 1rem; color: var(--light-text);">📋</div> -->
                    <h3>No Orders Yet</h3>
                    <p style="color: var(--light-text);">You haven't placed any service orders yet.</p>
                    <a href="dashboard.php" class="btn btn-primary">Book a Service</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <div class="service-card">
                    <div class="service-header">
                        <div class="service-info">
                            <h4><?php echo htmlspecialchars($order['service_type']); ?></h4>
                            <p><strong>Order </strong> - <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="text-center">
                            <span class="status-badge status-<?php echo str_replace('_', '-', $order['status']); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                            </span>
                            <?php if ($order['service_amount']): ?>
                                <br><strong style="color: var(--success-color);">₹<?php echo number_format($order['service_amount'], 2); ?></strong>
                            <?php endif; ?>
                            <?php if ($order['payment_status'] === 'paid'): ?>
                                <br><span class="status-badge" style="background: #d4edda; color: #155724;"> Paid</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1rem;">
                        <div>
                            <h5 style="color: var(--primary-color); margin-bottom: 0.5rem;">Engineer Details</h5>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($order['engineer_name']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['engineer_email']); ?></p>
                            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($order['engineer_mobile']); ?></p>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($order['engineer_location']); ?></p>
                        </div>
                        <div>
                            <h5 style="color: var(--primary-color); margin-bottom: 0.5rem;">Service Details</h5>
                            <p><strong>Service:</strong> <?php echo htmlspecialchars($order['service_type']); ?></p>
                            <p><strong>Scheduled Date:</strong> <?php echo date('M d, Y', strtotime($order['service_date'])); ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                            <?php if ($order['updated_at'] !== $order['created_at']): ?>
                            <p><strong>Last Updated:</strong> <?php echo date('M d, Y H:i', strtotime($order['updated_at'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="padding: 1rem; background: var(--light-bg); border-radius: var(--border-radius);">
                        <?php
                        $status_messages = [
                            'pending' => ' Your request is pending. The engineer will respond soon.',
                            'accepted' => ' Your request has been accepted! The engineer will contact you.',
                            'not_available' => ' The engineer is not available for this service.',
                            'completed_unpaid' => ' Service completed! Please make payment to finalize.',
                            'completed_paid' => ' Service completed and payment successful!'
                        ];
                        ?>
                        <p style="margin: 0; color: var(--dark-text);">
                            <?php echo $status_messages[$order['status']] ?? 'Status unknown'; ?>
                        </p>
                    </div>

                    <?php if ($order['status'] === 'completed_unpaid' && $order['service_amount']): ?>
                    <div style="margin-top: 1rem; padding: 1.5rem; background: linear-gradient(135deg, #e8f5e8, #f0f9f0); border-radius: var(--border-radius); border: 2px solid var(--success-color);">
                        <div class="d-flex justify-between align-center">
                            <div>
                                <h5 style="color: var(--success-color); margin-bottom: 0.5rem;">💳 Payment Required</h5>
                                <p style="margin: 0; font-size: 1.2rem;"><strong>Amount: ₹<?php echo number_format($order['service_amount'], 2); ?></strong></p>
                                <p style="margin: 0; font-size: 0.9rem; color: var(--light-text);">Secure payment gateway</p>
                            </div>
                            <form method="POST" style="margin: 0;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <button type="submit" name="pay_order" class="btn btn-success" style="font-size: 1.1rem; padding: 0.75rem 1.5rem;">
                                    💳 Pay Now
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>

    <style>
        .status-completed-unpaid {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-completed-paid {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</body>
</html>
