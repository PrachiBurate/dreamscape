<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is logged in and session is valid
if (!isLoggedIn() || !isset($_SESSION['admin_id'])) {
    redirect("login.php");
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

// Handle package deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $package_id = intval($_GET['delete']);
        // Check if package exists
        $package = $db->selectOne("SELECT id, image FROM home_packages WHERE id = ?", [$package_id]);
        if (!$package) {
            throw new Exception("Package not found.");
        }
        $db->delete("home_packages", "id = :id", ['id' => $package_id]);
        // Delete image file
        if (!empty($package['image']) && file_exists('../' . $package['image'])) {
            unlink('../' . $package['image']);
        }
        $_SESSION['success'] = "Home package deleted successfully.";
        redirect("home-packages.php");
    } catch (Exception $e) {
        error_log("Error deleting home package: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting home package: " . $e->getMessage();
        redirect("home-packages.php");
    }
}

// Fetch all home packages
try {
    $packages = $db->select("SELECT * FROM home_packages ORDER BY created_at DESC");
} catch (Exception $e) {
    error_log("Error fetching home packages: " . $e->getMessage());
    $error_message = "Error fetching home packages: " . $e->getMessage();
    $packages = [];
}

$pageTitle = 'Manage Home Packages';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= SITE_NAME ?> Admin</title>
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

        .sidebar {
            width: 260px;
            background-color: var(--text-dark);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: var(--spacing-md);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .sidebar-brand {
            font-size: 26px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-brand span {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: var(--spacing-md) 0;
        }

        .menu-item {
            padding: 14px var(--spacing-md);
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            font-size: 15px;
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--primary);
        }

        .menu-item i {
            margin-right: var(--spacing-sm);
            width: 24px;
            text-align: center;
        }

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

        .alert {
            border-radius: var(--border-radius);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            font-size: 14px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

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

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
        }

        .table {
            background-color: var(--background);
            border-radius: var(--border-radius);
            overflow: hidden;
            width: 100%;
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

        .image-thumbnail {
            max-width: 80px;
            height: auto;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            display: block;
            object-fit: cover;
        }

        .image-thumbnail:hover {
            transform: scale(1.05);
            box-shadow: var(--box-shadow);
        }

        .image-placeholder {
            width: 80px;
            height: 60px;
            background-color: var(--background-alt);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                z-index: 1000;
            }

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

            .table-responsive {
                overflow-x: auto;
            }

            .table th, .table td {
                font-size: 12px;
                padding: var(--spacing-sm);
            }

            .image-thumbnail, .image-placeholder {
                max-width: 60px;
                height: 45px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .section-title {
                font-size: 20px;
            }

            .btn {
                padding: var(--spacing-xs) var(--spacing-sm);
                font-size: 12px;
            }

            .table th, .table td {
                font-size: 10px;
            }

            .image-thumbnail, .image-placeholder {
                max-width: 50px;
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">Dream<span>scape</span></a>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="hero-section.php" class="menu-item"><i class="fas fa-image"></i> Hero Section</a>
            <a href="home-packages.php" class="menu-item active"><i class="fas fa-suitcase"></i> Home Packages</a>
            <a href="add-home-package.php" class="menu-item"><i class="fas fa-plus-circle"></i> Add Home Package</a>
            <a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a>
            <a href="add-service.php" class="menu-item"><i class="fas fa-plus-circle"></i> Add Service</a>
            <a href="packages.php" class="menu-item">
                <i class="fas fa-suitcase"></i> Packages
            </a>
            <a href="add-package.php" class="menu-item">
                <i class="fas fa-plus-circle"></i> Add Package
            </a>
            <a href="testimonials.php" class="menu-item"><i class="fas fa-quote-left"></i> Testimonials</a>
            <a href="add-testimonial.php" class="menu-item"><i class="fas fa-plus-circle"></i> Add Testimonials</a>
            <a href="settings.php" class="menu-item"><i class="fas fa-cog"></i> Settings</a>
            <a href="<?= BASE_URL ?>" target="_blank" class="menu-item"><i class="fas fa-external-link-alt"></i> View Website</a>
            <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <!-- Home Packages Content -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Home Packages</h2>
                <a href="add-home-package.php" class="btn btn-primary">Add New Package</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($packages)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No packages found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($packages as $package): ?>
                                <tr>
                                    <td><?= htmlspecialchars($package['title']) ?></td>
                                    <td>
                                        <?php
                                        // Normalize image path
                                        $image_path = trim($package['image']);
                                        if (!empty($image_path)) {
                                            $image_path = ltrim($image_path, '/\\');
                                            $full_image_path = '../' . $image_path;
                                            $image_url = rtrim(BASE_URL, '/') . '/' . $image_path;
                                            if (file_exists($full_image_path)) {
                                                echo '<img src="' . htmlspecialchars($image_url) . '" alt="Package Image" class="image-thumbnail">';
                                            } else {
                                                error_log("Image not found at: $full_image_path");
                                                echo '<div class="image-placeholder">Image Not Found</div>';
                                            }
                                        } else {
                                            echo '<div class="image-placeholder">No Image</div>';
                                        }
                                        ?>
                                    </td>
                                    <td><?= htmlspecialchars($package['days']) ?> Days / <?= htmlspecialchars($package['nights']) ?> Nights</td>
                                    <td>$<?= number_format($package['price'], 2) ?> / <?= htmlspecialchars($package['price_text']) ?></td>
                                    <td><?= $package['is_featured'] ? 'Yes' : 'No' ?></td>
                                    <td>
                                        <a href="add-home-package.php?id=<?= $package['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="home-packages.php?delete=<?= $package['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this package?');"><i class="fas fa-trash"></i> Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>