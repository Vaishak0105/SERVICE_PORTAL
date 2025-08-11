<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('engineer');

$database = new Database();
$db = $database->getConnection();

// Get engineer info
$query = "SELECT * FROM service_engineers WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$engineer = $stmt->fetch(PDO::FETCH_ASSOC);

// Get order counts
$query = "SELECT COUNT(*) as total_orders FROM service_orders WHERE engineer_id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];

$query = "SELECT COUNT(*) as pending_orders FROM service_orders WHERE engineer_id = ? AND status = 'pending'";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['pending_orders'];

$query = "SELECT COUNT(*) as accepted_orders FROM service_orders WHERE engineer_id = ? AND status = 'accepted'";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$accepted_orders = $stmt->fetch(PDO::FETCH_ASSOC)['accepted_orders'];

// Get recent orders
$query = "SELECT so.*, u.name as user_name, u.phone as user_phone 
          FROM service_orders so 
          JOIN users u ON so.user_id = u.id 
          WHERE so.engineer_id = ? 
          ORDER BY so.created_at DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineer Dashboard - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
   <?php include "Header.php" ?>
   

    <div class="container">
        <!-- Welcome Section -->
        <div class="card">
            <div class="d-flex align-center gap-2">
                <img src="uploads/<?php echo $engineer['profile_photo']; ?>" alt="Profile" class="profile-img">
                <div>
                    <h2>Welcome, <?php echo htmlspecialchars($engineer['name']); ?>!</h2>
                    <p style="color: var(--light-text);">Manage your services and orders from your dashboard</p>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, var(--warning-color), #f39c12);">
                <div class="stat-number"><?php echo $pending_orders; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, var(--success-color), #27ae60);">
                <div class="stat-number"><?php echo $accepted_orders; ?></div>
                <div class="stat-label">Accepted Orders</div>
            </div>
        </div>

        <!-- New Orders Notification -->
        <?php if ($pending_orders > 0): ?>
        <div class="notification notification-info">
            <strong> New Orders Available!</strong> You have <?php echo $pending_orders; ?> pending order(s) waiting for your response.
            <a href="view-orders.php" class="btn btn-primary" style="margin-left: 1rem;">View Orders</a>
        </div>
        <?php endif; ?>

        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Orders</h3>
            </div>
            <?php if (empty($recent_orders)): ?>
                <p class="text-center" style="color: var(--light-text); padding: 2rem;">No orders yet. Enable your services to start receiving orders.</p>
            <?php else: ?>
                <?php foreach ($recent_orders as $order): ?>
                <div class="service-card">
                    <div class="d-flex justify-between align-center">
                        <div>
                            <h4><?php echo htmlspecialchars($order['service_type']); ?></h4>
                            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></p>
                            <p><strong>Service Date:</strong> <?php echo date('M d, Y', strtotime($order['service_date'])); ?></p>
                        </div>
                        <div class="text-center">
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                            <br>
                            <small style="color: var(--light-text);">
                                <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="text-center">
                    <a href="view-orders.php" class="btn btn-outline">View All Orders</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="card-grid">
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--secondary-color);">⚙️</div> -->
                <h4>Enable Services</h4>
                <p>Configure the services you offer to customers</p>
                <a href="enable-works.php" class="btn btn-primary">Manage Services</a>
            </div>
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--success-color);">📋</div> -->
                <h4>View Orders</h4>
                <p>Check and respond to customer service requests</p>
                <a href="view-orders.php" class="btn btn-success">View Orders</a>
            </div>
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--warning-color);">👤</div> -->
                <h4>Update Profile</h4>
                <p>Keep your profile information up to date</p>
                <a href="update-profile.php" class="btn btn-warning">Update Profile</a>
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
