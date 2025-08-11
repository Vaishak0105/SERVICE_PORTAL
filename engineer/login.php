<?php
require_once '../config/config.php';
require_once '../config/database.php';

$error = '';

if ($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            $query = "SELECT id, name, email, password FROM service_engineers WHERE email = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() == 1) {
                $engineer = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $engineer['password'])) {
                    $_SESSION['engineer_id'] = $engineer['id'];
                    $_SESSION['engineer_name'] = $engineer['name'];
                    $_SESSION['engineer_email'] = $engineer['email'];
                    redirect('dashboard.php');
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "Email not found.";
            }
        } catch (Exception $e) {
            $error = "Login failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineer Login - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="nav-brand">Service Portal</a>
            <ul class="nav-menu">
                <li><a href="../index.php" class="nav-link">Home</a></li>
                <li><a href="register.php" class="nav-link">Engineer Register</a></li>
                <li><a href="../user/login.php" class="nav-link">User Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div style="max-width: 500px; margin: 0 auto;">
            <div class="card">
                <div class="card-header text-center">
                    <h2 class="card-title">Engineer Login</h2>
                    <p>Access your engineer dashboard</p>
                </div>

                <?php if ($error): ?>
                    <div class="notification notification-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
