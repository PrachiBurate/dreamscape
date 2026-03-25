<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php'; 

// Check if user is logged in
if (!isLoggedIn()) {
    redirect("login.php");
}

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        $db->delete("services", "id = :id", [':id' => $id]);
        $_SESSION['success'] = "Service deleted successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Failed to delete service: " . $e->getMessage();
    }
    
    redirect("services.php");
}

// Get all services
try {
    $services = $db->select("SELECT * FROM services ORDER BY title ASC");
} catch (Exception $e) {
    $_SESSION['error'] = "Error fetching services: " . $e->getMessage();
    $services = [];
}

// Process messages
$success_message = '';
$error_message = '';

if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}

$pageTitle = 'Manage Services';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - <?= SITE_NAME ?> Admin</title>
    <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="https://cdn.lineicons.com/4.0/lineicons.css">
    <style>
        :root {
            --primary: #eec41e;
            --secondary: #0396e8;
            --accent: #ffd700;
            --text-dark: #333333;
            --text-light: #777777;
            --background: #ffffff;
            --background-alt: #f8f9fa;
            --border-color: #e0e0e0;
            --border-radius-sm: 4px;
            --border-radius: 8px;
            --border-radius-lg: 12px;
            --spacing-xs: 5px;
            --spacing-sm: 10px;
            --spacing-md: 20px;
            --spacing-lg: 30px;
            --spacing-xl: 50px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --box-shadow-lg: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--background-alt);
            min-height: 100vh;
            display: flex;
        }

     
        .menu-item {
            padding: 12px var(--spacing-md);
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--primary);
        }

        .menu-item i {
            margin-right: var(--spacing-sm);
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: var(--spacing-md);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
            background-color: var(--background);
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-name {
            margin-right: var(--spacing-md);
            font-weight: 500;
            color: var(--text-dark);
        }

        .logout-btn {
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .logout-btn:hover {
            color: #e74c3c;
        }

        .logout-btn i {
            margin-left: var(--spacing-xs);
        }

        /* Content Section Styles */
        .content-section {
            background-color: var(--background);
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
            margin-bottom: var(--spacing-lg);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-md);
            padding-bottom: var(--spacing-sm);
            border-bottom: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        /* Service Cards Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .service-card {
            background-color: var(--background);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }
        
        .service-card-header {
            padding: 15px;
            background-color: var(--background-alt);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .service-icon-container {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(238, 196, 30, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .service-icon {
            font-size: 24px;
            color: var(--primary);
        }

        .service-icon-image {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }
        
        .service-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }
        
        .service-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .badge-active {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .badge-inactive {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .service-card-body {
            padding: 15px;
            flex: 1;
        }
        
        .service-description {
            color: var(--text-light);
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .service-meta {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: var(--text-light);
        }
        
        .service-meta i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }
        
        .service-card-footer {
            padding: 15px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            background-color: var(--background-alt);
        }
        
        .service-action {
            padding: 6px 12px;
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .service-action i {
            margin-right: 5px;
        }
        
        .action-edit {
            background-color: rgba(3, 150, 232, 0.1);
            color: var(--secondary);
        }
        
        .action-edit:hover {
            background-color: var(--secondary);
            color: white;
        }
        
        .action-delete {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .action-delete:hover {
            background-color: #dc3545;
            color: white;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background-color: var(--background-alt);
            border-radius: var(--border-radius);
            margin-top: 20px;
        }
        
        .empty-state-icon {
            font-size: 48px;
            color: var(--text-light);
            margin-bottom: 15px;
        }
        
        .empty-state-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .empty-state-message {
            color: var(--text-light);
            margin-bottom: 20px;
        }
        
        /* Add button */
        .add-button {
            background-color: var(--primary);
            color: var(--text-dark);
            font-weight: 600;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            display: inline-flex;
            align-items: center;
            transition: var(--transition);
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .add-button:hover {
            background-color: #d4ae18;
            transform: translateY(-2px);
            text-decoration: none;
            color: var(--text-dark);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
        
        .add-button i {
            margin-right: 8px;
        }

        /* Special style for empty state button */
        .empty-state .add-button {
            font-size: 16px;
            padding: 14px 28px;
            margin-top: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }
            
            .services-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                flex-direction: column;
                gap: var(--spacing-sm);
                align-items: flex-start;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
   <!-- Sidebar -->
      <?php include '../includes/sidebar_template.php'; ?>


    
    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= $pageTitle ?></h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
        
        <!-- Messages -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
        <?php endif; ?>
        
        <!-- Services Content -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">All Services</h2>
                <a href="add-service.php" class="add-button">
                    <i class="fas fa-plus"></i> Add New Service
                </a>
            </div>
            
            <?php if (count($services) > 0): ?>
                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <div class="service-card">
                            <div class="service-card-header">
                                <div class="service-icon-container">
                                    <?php if (strpos($service['icon'], '/') !== false): ?>
                                        <!-- Local image path -->
                                        <img src="<?= htmlspecialchars($service['icon']) ?>" alt="Service icon" class="service-icon-image">
                                    <?php else: ?>
                                        <!-- Icon class -->
                                        <i class="<?= htmlspecialchars($service['icon']) ?> service-icon"></i>
                                    <?php endif; ?>
                                </div>
                                <h3 class="service-title"><?= htmlspecialchars($service['title']) ?></h3>
                                <span class="service-badge <?= $service['status'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $service['status'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </div>
                            <div class="service-card-body">
                                <p class="service-description"><?= htmlspecialchars($service['description']) ?></p>
                                <div class="service-meta">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Created: <?= date('M d, Y', strtotime($service['created_at'])) ?></span>
                                </div>
                            </div>
                            <div class="service-card-footer">
                                <a href="edit-service.php?id=<?= $service['id'] ?>" class="service-action action-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete-services.php?id=<?= $service['id'] ?>" class="service-action action-delete" onclick="return confirm('Are you sure you want to delete this service?');">
    <i class="fas fa-trash"></i> Delete
</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3 class="empty-state-title">No Services Found</h3>
                    <p class="empty-state-message">You haven't added any services yet. Get started by adding your first service.</p>
                    <a href="add-service.php" class="add-button">
                        <i class="fas fa-plus"></i> Add Your First Service
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>