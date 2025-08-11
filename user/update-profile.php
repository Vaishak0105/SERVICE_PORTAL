<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('user');

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Get current user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email) || empty($address) || empty($phone)) {
        $error = "All fields are required.";
    } else {
        try {
            // Check if email is already taken by another user
            $query = "SELECT id FROM users WHERE email = ? AND id != ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Email already taken by another user.";
            } else {
                $profile_photo = $user['profile_photo'];
                
                // Handle profile photo upload
                if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
                    $uploaded_file = uploadFile($_FILES['profile_photo']);
                    if ($uploaded_file) {
                        $profile_photo = $uploaded_file;
                        // Delete old photo if it's not the default
                        if ($user['profile_photo'] !== 'default-avatar.jpg') {
                            @unlink('../uploads/' . $user['profile_photo']);
                        }
                    }
                }
                
                // Handle password update
                $update_password = false;
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = "Current password is required to set a new password.";
                    } elseif (!password_verify($current_password, $user['password'])) {
                        $error = "Current password is incorrect.";
                    } elseif (strlen($new_password) < 6) {
                        $error = "New password must be at least 6 characters long.";
                    } elseif ($new_password !== $confirm_password) {
                        $error = "New passwords do not match.";
                    } else {
                        $update_password = true;
                    }
                }
                
                if (empty($error)) {
                    if ($update_password) {
                        $query = "UPDATE users SET name = ?, email = ?, address = ?, phone = ?, profile_photo = ?, password = ? WHERE id = ?";
                        $stmt = $db->prepare($query);
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $result = $stmt->execute([$name, $email, $address, $phone, $profile_photo, $hashed_password, $_SESSION['user_id']]);
                    } else {
                        $query = "UPDATE users SET name = ?, email = ?, address = ?, phone = ?, profile_photo = ? WHERE id = ?";
                        $stmt = $db->prepare($query);
                        $result = $stmt->execute([$name, $email, $address, $phone, $profile_photo, $_SESSION['user_id']]);
                    }
                    
                    if ($result) {
                        $success = "Profile updated successfully!";
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        // Refresh user data
                        $user['name'] = $name;
                        $user['email'] = $email;
                        $user['address'] = $address;
                        $user['phone'] = $phone;
                        $user['profile_photo'] = $profile_photo;
                    } else {
                        $error = "Failed to update profile. Please try again.";
                    }
                }
            }
        } catch (Exception $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "Header.php" ?>

    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="card">
                <div class="card-header text-center">
                    <img src="uploads/<?php echo $user['profile_photo']; ?>" alt="Profile" class="profile-img profile-img-large">
                    <h2 class="card-title">Update Profile</h2>
                    <p>Keep your profile information up to date</p>
                </div>

                <?php if ($error): ?>
                    <div class="notification notification-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="notification notification-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        <small style="color: var(--light-text);">Leave empty to keep current photo</small>
                    </div>

                    <hr style="margin: 2rem 0;">
                    <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Change Password (Optional)</h4>

                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>

                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                        <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                    </div>
                </form>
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
