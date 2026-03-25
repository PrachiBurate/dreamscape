<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php'; // Include sidebar logic only

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// If not logged in, redirect
if (!isLoggedIn()) {
    redirect("login.php");
    exit;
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

// Get dashboard statistics
try {
    $total_packages_raw = $db->select("SELECT COUNT(DISTINCT id) as count FROM packages")[0]['count'] ?? 0;
    $total_packages = max(0, $total_packages_raw - 1);
    $featured_packages = $db->select("SELECT COUNT(DISTINCT id) as count FROM packages WHERE is_featured = 1")[0]['count'] ?? 0;
} catch (Exception $e) {
    error_log("Error fetching dashboard stats: " . $e->getMessage());
    $total_packages = 0;
    $featured_packages = 0;
}

$pageTitle = 'Dashboard';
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
    <style>
        :root {
            --primary: #eec41e;
            --secondary: #0396e8;
            --accent: #ffd700;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --background: #ffffff;
            --background-alt: #f8f9fa;
            --border-color: #dee2e6;
            --border-radius-sm: 6px;
            --border-radius: 10px;
            --border-radius-lg: 14px;
            --spacing-xs: 8px;
            --spacing-sm: 12px;
            --spacing-md: 24px;
            --spacing-lg: 36px;
            --spacing-xl: 60px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --box-shadow-lg: 0 6px 18px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--text-dark);
            background-color: var(--background-alt);
            min-height: 100vh;
            display: flex;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: var(--spacing-md);
            transition: var(--transition);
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
            font-size: 28px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .user-name {
            font-weight: 500;
            color: var(--text-dark);
        }

        .logout-btn {
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
        }

        .logout-btn:hover {
            background-color: #e74c3c;
            color: white;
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
        }

        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Card Styles */
        .dashboard-card {
            background-color: var(--background);
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            text-align: center;
            transition: var(--transition);
            height: 160px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: 4px solid var(--primary);
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--box-shadow-lg);
        }

        .card-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: var(--spacing-sm);
        }

        .card-title {
            font-size: 16px;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Alert Styles */
        .alert {
            border-radius: var(--border-radius);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Button Styles */
        .btn {
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: #d4a917;
            border-color: #d4a917;
        }

        .btn-info {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }

        .btn-info:hover {
            background-color: #027acc;
            border-color: #027acc;
        }

        /* Table Styles */
        .table {
            background-color: var(--background);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table th {
            background-color: var(--background-alt);
            color: var(--text-dark);
            font-weight: 600;
            padding: var(--spacing-md);
        }

        .table td {
            padding: var(--spacing-md);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: var(--background-alt);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-control {
            border-radius: var(--border-radius-sm);
            padding: var(--spacing-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 8px rgba(238, 196, 30, 0.2);
        }

        .form-control-file {
            padding: var(--spacing-xs);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 220px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding-top: var(--spacing-lg);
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

            .dashboard-card {
                margin-bottom: var(--spacing-md);
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .section-title {
                font-size: 20px;
            }

            .card-value {
                font-size: 26px;
            }

            .card-title {
                font-size: 14px;
            }

            .btn {
                padding: var(--spacing-xs) var(--spacing-sm);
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
                <!-- Display username from session -->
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

        <!-- Dashboard Content -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Dashboard Overview</h2>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-value"><?= $total_packages ?></div>
                        <div class="card-title">Total Packages</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-value"><?= $featured_packages ?></div>
                        <div class="card-title">Featured Packages</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-value">0</div>
                        <div class="card-title">Pending Messages</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-4">
                <h3 class="section-title">Quick Actions</h3>
                <a href="add-package.php" class="btn btn-primary">Add New Package</a>
                <a href="packages.php" class="btn btn-info">View All Packages</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>