<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('engineer');

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle form submission
if ($_POST) {
    $services = $_POST['services'] ?? [];
    $descriptions = $_POST['descriptions'] ?? [];
    
    if (empty($services)) {
        $error = "Please select at least one service.";
    } else {
        try {
            // Delete existing services for this engineer
            $query = "DELETE FROM engineer_services WHERE engineer_id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$_SESSION['engineer_id']]);
            
            // Insert new services
            $query = "INSERT INTO engineer_services (engineer_id, service_type, description) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            
            foreach ($services as $service) {
                $description = $descriptions[$service] ?? '';
                if (!empty($description)) {
                    $stmt->execute([$_SESSION['engineer_id'], $service, $description]);
                }
            }
            
            $success = "Services updated successfully!";
        } catch (Exception $e) {
            $error = "Failed to update services. Please try again.";
        }
    }
}

// Get current services
$query = "SELECT service_type, description FROM engineer_services WHERE engineer_id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['engineer_id']]);
$current_services = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_service_data = [];
foreach ($current_services as $service) {
    $current_service_data[$service['service_type']] = $service['description'];
}

$available_services = [
    'Electrician' => 'E',
    'Home Appliance Repair Technician' => 'HP',
    'Plumber' => 'PB',
    'Painter' => 'PI',
    'Mechanic' => 'MECH'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enable Works - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
       <?php include "Header.php" ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Enable Your Services</h2>
                <p>Select the services you offer and provide descriptions for each</p>
            </div>

            <?php if ($error): ?>
                <div class="notification notification-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="notification notification-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" id="servicesForm">
                <div class="card-grid">
                    <?php foreach ($available_services as $service => $icon): ?>
                    <div class="card">
                        <div class="text-center mb-2">
                            <div style="font-size: 3rem; margin-bottom: 1rem;"><?php echo $icon; ?></div>
                            <h4><?php echo $service; ?></h4>
                        </div>
                        
                        <div class="form-group">
                            <label class="d-flex align-center gap-1">
                                <input type="checkbox" name="services[]" value="<?php echo $service; ?>" 
                                       <?php echo isset($current_service_data[$service]) ? 'checked' : ''; ?>
                                       onchange="toggleDescription('<?php echo $service; ?>')">
                                <span>I offer this service</span>
                            </label>
                        </div>
                        
                        <div class="form-group" id="desc_<?php echo str_replace(' ', '_', $service); ?>" 
                             style="display: <?php echo isset($current_service_data[$service]) ? 'block' : 'none'; ?>;">
                            <label class="form-label">Service Description</label>
                            <textarea name="descriptions[<?php echo $service; ?>]" class="form-control" rows="3" 
                                      placeholder="Describe your expertise and services for <?php echo $service; ?>..."><?php echo isset($current_service_data[$service]) ? htmlspecialchars($current_service_data[$service]) : ''; ?></textarea>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Update Services</button>
                    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDescription(service) {
            const checkbox = document.querySelector(`input[value="${service}"]`);
            const descDiv = document.getElementById(`desc_${service.replace(/ /g, '_')}`);
            
            if (checkbox.checked) {
                descDiv.style.display = 'block';
            } else {
                descDiv.style.display = 'none';
                descDiv.querySelector('textarea').value = '';
            }
        }

        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
