<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('engineer');

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle status update
if ($_POST && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $service_amount = $_POST['service_amount'] ?? null;
    
    try {
        if ($status === 'completed_unpaid' && !empty($service_amount)) {
            // Update order with amount and status
            $query = "UPDATE service_orders SET status = ?, service_amount = ? WHERE id = ? AND engineer_id = ?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$status, $service_amount, $order_id, $_SESSION['engineer_id']])) {
                $success = "Order marked as completed with service amount ₹" . number_format($service_amount, 2);
            } else {
                $error = "Failed to update order.";
            }
        } else {
            // Regular status update
            $query = "UPDATE service_orders SET status = ? WHERE id = ? AND engineer_id = ?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$status, $order_id, $_SESSION['engineer_id']])) {
                $success = "Order status updated successfully!";
            } else {
                $error = "Failed to update order status.";
            }
        }
    } catch (Exception $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Get all orders for this engineer
$query = "SELECT so.*, u.name as user_name, u.email as user_email, u.phone as user_phone, u.address as user_address
          FROM service_orders so 
          JOIN users u ON so.user_id = u.id 
          WHERE so.engineer_id = ? 
          ORDER BY so.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
       <?php include "Header.php" ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Service Orders</h2>
                <p>Manage your customer service requests</p>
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
                    <p style="color: var(--light-text);">You haven't received any service requests yet. Make sure your services are enabled to start receiving orders.</p>
                    <a href="enable-works.php" class="btn btn-primary">Enable Services</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <div class="service-card">
                    <div class="service-header">
                        <div class="service-info">
                            <h4><?php echo htmlspecialchars($order['service_type']); ?></h4>
                            <p><strong>Order #<?php echo $order['id']; ?></strong> - <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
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

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1.5rem;">
                        <div>
                            <h5 style="color: var(--primary-color); margin-bottom: 0.5rem;">Customer Details</h5>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></p>
                            <p><strong>Address:</strong> <?php echo htmlspecialchars($order['user_address']); ?></p>
                        </div>
                        <div>
                            <h5 style="color: var(--primary-color); margin-bottom: 0.5rem;">Service Details</h5>
                            <p><strong>Service:</strong> <?php echo htmlspecialchars($order['service_type']); ?></p>
                            <p><strong>Requested Date:</strong> <?php echo date('M d, Y', strtotime($order['service_date'])); ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                            <?php if ($order['payment_date']): ?>
                            <p><strong>Payment Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['payment_date'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($order['status'] === 'pending'): ?>
                    <div class="d-flex gap-1">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" class="btn btn-success">Accept Order</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <input type="hidden" name="status" value="not_available">
                            <button type="submit" class="btn btn-danger">Not Available</button>
                        </form>
                    </div>
                    <?php elseif ($order['status'] === 'accepted'): ?>
                    <div>
                        <button class="btn btn-primary" onclick="showCompleteModal(<?php echo $order['id']; ?>)">Mark as Completed</button>
                    </div>
                    <?php elseif ($order['status'] === 'completed_unpaid'): ?>
                    <div style="padding: 1rem; background: #fff3cd; border-radius: var(--border-radius); border: 1px solid #ffeaa7;">
                        <p style="margin: 0; color: #856404;">
                            ⏳ <strong>Waiting for Payment</strong><br>
                            Service amount: <strong>₹<?php echo number_format($order['service_amount'], 2); ?></strong><br>
                            Customer will receive payment link to complete the transaction.
                        </p>
                    </div>
                    <?php elseif ($order['status'] === 'completed_paid'): ?>
                    <div style="padding: 1rem; background: #d4edda; border-radius: var(--border-radius); border: 1px solid #c3e6cb;">
                        <p style="margin: 0; color: #155724;">
                             <strong>Service Completed & Paid</strong><br>
                            Amount received: <strong>₹<?php echo number_format($order['service_amount'], 2); ?></strong>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Complete Service Modal -->
    <div id="completeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: var(--border-radius); max-width: 500px; width: 90%;">
            <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Complete Service</h3>
            <form method="POST">
                <input type="hidden" id="modalOrderId" name="order_id">
                <input type="hidden" name="status" value="completed_unpaid">
                
                <div class="form-group">
                    <label class="form-label">Service Amount (₹)</label>
                    <input type="number" name="service_amount" class="form-control" step="0.01" min="1" placeholder="Enter service amount" required>
                    <small style="color: var(--light-text);">Enter the total amount for this service</small>
                </div>
                
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary">Complete & Set Amount</button>
                    <button type="button" class="btn btn-outline" onclick="closeCompleteModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showCompleteModal(orderId) {
            document.getElementById('modalOrderId').value = orderId;
            document.getElementById('completeModal').style.display = 'block';
        }

        function closeCompleteModal() {
            document.getElementById('completeModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('completeModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCompleteModal();
            }
        });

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
