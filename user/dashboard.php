<?php
require_once '../config/config.php';
require_once '../config/database.php';
requireLogin('user');

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Get filter parameter
$filter_service = $_GET['filter'] ?? 'all';

// Handle service booking
if ($_POST && isset($_POST['engineer_id']) && isset($_POST['service_type'])) {
    $engineer_id = $_POST['engineer_id'];
    $service_type = $_POST['service_type'];
    $service_date = $_POST['service_date'];
    
    if (empty($service_date)) {
        $error = "Please select a service date.";
    } elseif (strtotime($service_date) < strtotime('today')) {
        $error = "Service date cannot be in the past.";
    } else {
        try {
            $query = "INSERT INTO service_orders (user_id, engineer_id, service_type, service_date) VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$_SESSION['user_id'], $engineer_id, $service_type, $service_date])) {
                $success = "Service request sent successfully! The engineer will respond soon.";
            } else {
                $error = "Failed to send service request. Please try again.";
            }
        } catch (Exception $e) {
            $error = "Database error. Please try again.";
        }
    }
}

// Build query based on filter
$whereClause = "WHERE es.is_active = 1";
$queryParams = [];

if ($filter_service !== 'all') {
    $whereClause .= " AND es.service_type = ?";
    $queryParams[] = $filter_service;
}

// Get all engineers with their services based on filter
$query = "SELECT se.*, es.service_type, es.description 
          FROM service_engineers se 
          JOIN engineer_services es ON se.id = es.engineer_id 
          $whereClause
          ORDER BY se.name, es.service_type";
$stmt = $db->prepare($query);
$stmt->execute($queryParams);
$engineer_services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group services by engineer
$engineers = [];
foreach ($engineer_services as $service) {
    $engineer_id = $service['id'];
    if (!isset($engineers[$engineer_id])) {
        $engineers[$engineer_id] = [
            'id' => $service['id'],
            'name' => $service['name'],
            'email' => $service['email'],
            'location' => $service['location'],
            'mobile' => $service['mobile'],
            'profile_photo' => $service['profile_photo'],
            'services' => []
        ];
    }
    $engineers[$engineer_id]['services'][] = [
        'type' => $service['service_type'],
        'description' => $service['description']
    ];
}

// Get service counts for filter badges
$service_counts = [];
$count_query = "SELECT es.service_type, COUNT(DISTINCT se.id) as engineer_count 
                FROM service_engineers se 
                JOIN engineer_services es ON se.id = es.engineer_id 
                WHERE es.is_active = 1 
                GROUP BY es.service_type";
$stmt = $db->prepare($count_query);
$stmt->execute();
$count_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($count_results as $count) {
    $service_counts[$count['service_type']] = $count['engineer_count'];
}

// Get total count
$total_query = "SELECT COUNT(DISTINCT se.id) as total_count 
                FROM service_engineers se 
                JOIN engineer_services es ON se.id = es.engineer_id 
                WHERE es.is_active = 1";
$stmt = $db->prepare($total_query);
$stmt->execute();
$total_count = $stmt->fetch(PDO::FETCH_ASSOC)['total_count'];

$available_services = [
    'Electrician' => 'E',
    'Home Appliance Repair Technician' => 'HA',
    'Plumber' => 'PB',
    'Painter' => 'PI',
    'Mechanic' => 'ME'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Service Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .filter-container {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .filter-tab {
            padding: 0.75rem 1.5rem;
            border: 2px solid #ddd;
            border-radius: 25px;
            background: white;
            color: var(--dark-text);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-tab:hover {
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.2);
        }
        
        .filter-tab.active {
            background: linear-gradient(135deg, var(--secondary-color), #3498db);
            color: white;
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .filter-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .filter-tab.active .filter-badge {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .filter-tab:not(.active) .filter-badge {
            background: var(--secondary-color);
            color: white;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--light-bg);
            border-radius: var(--border-radius);
        }
        
        .results-count {
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .clear-filter {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .clear-filter:hover {
            text-decoration: underline;
        }
        
        .service-icon {
            font-size: 1.2rem;
        }
        
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }
        
        .filter-mobile-toggle {
            display: none;
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            margin-bottom: 1rem;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .filter-mobile-toggle {
                display: block;
            }
            
            .filter-tabs {
                display: none;
                flex-direction: column;
            }
            
            .filter-tabs.show {
                display: flex;
            }
            
            .filter-tab {
                justify-content: center;
                text-align: center;
            }
            
            .results-header {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
  <?php include "Header.php" ?>
    
    <div class="container">
        <!-- Welcome Section -->
        <div class="card">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p style="color: var(--light-text);">Find and book professional services from verified engineers</p>
        </div>

        <?php if ($error): ?>
            <div class="notification notification-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="notification notification-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Service Filter -->
        <div class="filter-container">
            <h3 style="text-align: center; margin-bottom: 1.5rem; color: var(--primary-color);">
                Filter by Service Type
            </h3>
            
            <!-- Mobile Filter Toggle -->
            <button class="filter-mobile-toggle" onclick="toggleMobileFilters()">
                Filter Services
            </button>
            
            <div class="filter-tabs" id="filterTabs">
                <a href="dashboard.php?filter=all" class="filter-tab <?php echo $filter_service === 'all' ? 'active' : ''; ?>">
                    <!-- <span class="service-icon">🔧</span> -->
                    <span>All Services</span>
                    <span class="filter-badge"><?php echo $total_count; ?></span>
                </a>
                
                <?php foreach ($available_services as $service => $icon): ?>
                <a href="dashboard.php?filter=<?php echo urlencode($service); ?>" 
                   class="filter-tab <?php echo $filter_service === $service ? 'active' : ''; ?>">
                    <span class="service-icon"><?php echo $icon; ?></span>
                    <span><?php echo $service; ?></span>
                    <span class="filter-badge"><?php echo $service_counts[$service] ?? 0; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Results Header -->
        <?php if ($filter_service !== 'all'): ?>
        <div class="results-header">
            <div class="results-count">
                <?php 
                $filtered_count = count($engineers);
                $service_name = $filter_service;
                echo "Showing $filtered_count engineer(s) for <strong>$service_name</strong>";
                ?>
            </div>
            <a href="dashboard.php" class="clear-filter"> Clear Filter</a>
        </div>
        <?php endif; ?>

        <!-- Available Engineers -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <?php if ($filter_service === 'all'): ?>
                        Available Service Engineers
                    <?php else: ?>
                        <?php echo $available_services[$filter_service] ?? '🔧'; ?> <?php echo $filter_service; ?> Engineers
                    <?php endif; ?>
                </h3>
                <p>Browse and book services from our verified professionals</p>
            </div>

            <?php if (empty($engineers)): ?>
                <div class="no-results">
                    <div style="font-size: 4rem; margin-bottom: 1rem; color: var(--light-text);">
                        <?php echo $filter_service !== 'all' ? ($available_services[$filter_service] ?? '🔍') : '🔍'; ?>
                    </div>
                    <h3>No Engineers Found</h3>
                    <?php if ($filter_service !== 'all'): ?>
                        <p style="color: var(--light-text);">
                            No engineers are currently available for <strong><?php echo $filter_service; ?></strong> services.
                        </p>
                        <a href="dashboard.php" class="btn btn-primary">View All Services</a>
                    <?php else: ?>
                        <p style="color: var(--light-text);">No service engineers are currently available. Please check back later.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach ($engineers as $engineer): ?>
                        <?php 
                        // If filtering, only show services that match the filter
                        $services_to_show = $engineer['services'];
                        if ($filter_service !== 'all') {
                            $services_to_show = array_filter($engineer['services'], function($service) use ($filter_service) {
                                return $service['type'] === $filter_service;
                            });
                        }
                        ?>
                        
                        <?php foreach ($services_to_show as $service): ?>
                        <div class="service-card">
                            <div class="service-header">
                                <img src="../engineer/uploads/<?php echo $engineer['profile_photo']; ?>" alt="Profile" class="profile-img">
                                <div class="service-info">
                                    <h4><?php echo htmlspecialchars($engineer['name']); ?></h4>
                                    <p><strong>
                                        <?php echo $available_services[$service['type']] ?? '🔧'; ?> 
                                        <?php echo htmlspecialchars($service['type']); ?>
                                    </strong></p>
                                    <p><?php echo htmlspecialchars($engineer['email']); ?></p>
                                    <p> <?php echo htmlspecialchars($engineer['mobile']); ?></p>
                                    <p> <?php echo htmlspecialchars($engineer['location']); ?></p>
                                </div>
                            </div>
                            
                            <div style="margin: 1rem 0;">
                                <h5 style="color: var(--primary-color);">Service Description:</h5>
                                <p style="color: var(--light-text);"><?php echo htmlspecialchars($service['description']); ?></p>
                            </div>

                            <button class="btn btn-primary w-100" onclick="openBookingModal(<?php echo $engineer['id']; ?>, '<?php echo htmlspecialchars($service['type']); ?>', '<?php echo htmlspecialchars($engineer['name']); ?>')">
                                 Book Now
                            </button>
                        </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Filter Shortcuts -->
        <?php if ($filter_service === 'all' && !empty($engineers)): ?>
        <div class="card">
            <div class="card-header text-center">
                <h3 class="card-title">🚀 Quick Service Search</h3>
                <p>Jump directly to the service you need</p>
            </div>
            <div class="card-grid">
                <?php foreach ($available_services as $service => $icon): ?>
                    <?php if (isset($service_counts[$service]) && $service_counts[$service] > 0): ?>
                    <a href="dashboard.php?filter=<?php echo urlencode($service); ?>" class="card text-center" style="text-decoration: none; transition: transform 0.3s ease;">
                        <div style="font-size: 3rem; margin-bottom: 1rem;"><?php echo $icon; ?></div>
                        <h4 style="color: var(--primary-color);"><?php echo $service; ?></h4>
                        <p style="color: var(--light-text);"><?php echo $service_counts[$service]; ?> engineer(s) available</p>
                        <div class="btn btn-outline">View Engineers</div>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: var(--border-radius); max-width: 500px; width: 90%;">
            <h3 id="modalTitle" style="margin-bottom: 1rem; color: var(--primary-color);"></h3>
            <form method="POST">
                <input type="hidden" id="modalEngineerId" name="engineer_id">
                <input type="hidden" id="modalServiceType" name="service_type">
                
                <div class="form-group">
                    <label class="form-label">Service Date</label>
                    <input type="date" name="service_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    <button type="button" class="btn btn-outline" onclick="closeBookingModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openBookingModal(engineerId, serviceType, engineerName) {
            document.getElementById('modalEngineerId').value = engineerId;
            document.getElementById('modalServiceType').value = serviceType;
            document.getElementById('modalTitle').textContent = `Book ${serviceType} service from ${engineerName}`;
            document.getElementById('bookingModal').style.display = 'block';
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
        }

        function toggleMobileFilters() {
            const filterTabs = document.getElementById('filterTabs');
            filterTabs.classList.toggle('show');
        }

        // Close modal when clicking outside
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });

        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });

        // Add hover effects to service cards
        document.querySelectorAll('.service-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow)';
            });
        });
    </script>
</body>
</html>
