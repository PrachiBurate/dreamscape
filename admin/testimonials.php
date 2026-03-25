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
    redirect(BASE_URL . '/admin/login.php');
}

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        // Fetch the testimonial to get the image path
        $testimonial = $db->selectOne("SELECT image FROM testimonials WHERE id = :id", ['id' => $id]);
        if ($testimonial) {
            // Delete the image file
            $imagePath = '../Uploads/' . $testimonial['image'];
            if (file_exists($imagePath) && $testimonial['image']) {
                unlink($imagePath);
            }
            // Delete the testimonial
            $db->delete("testimonials", "id = :id", ['id' => $id]);
            $_SESSION['success'] = "Testimonial deleted successfully.";
        }
        redirect(BASE_URL . '/admin/testimonials.php');
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting testimonial: " . $e->getMessage();
    }
}

// Fetch all testimonials
try {
    $testimonials = $db->select("SELECT * FROM testimonials ORDER BY created_at DESC");
} catch (Exception $e) {
    $_SESSION['error'] = "Error fetching testimonials: " . $e->getMessage();
    $testimonials = [];
}

$pageTitle = 'Manage Testimonials';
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

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: var(--box-shadow);
        }

        .sidebar-header {
            padding: var(--spacing-md);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .sidebar-brand span {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: var(--spacing-md) 0;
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

        /* Testimonial Cards Grid */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .testimonial-card {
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

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .testimonial-card-header {
            padding: 15px;
            background-color: var(--background-alt);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .testimonial-icon-container {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(238, 196, 30, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .testimonial-icon {
            font-size: 24px;
            color: var(--primary);
        }

        .testimonial-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }

        .testimonial-card-body {
            padding: 15px;
            flex: 1;
        }

        .testimonial-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: var(--border-radius-sm);
            margin-bottom: 15px;
        }

        .testimonial-message {
            color: var(--text-light);
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .testimonial-meta {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: var(--text-light);
        }

        .testimonial-meta i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        .testimonial-card-footer {
            padding: 15px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            background-color: var(--background-alt);
        }

        .testimonial-action {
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

        .testimonial-action i {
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
            color/datacenter white;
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

        /* Alert Styles */
        .alert {
            padding: 15px;
            margin-bottom: var(--spacing-md);
            border-radius: var(--border-radius-sm);
            display: flex;
            align-items: center;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert i {
            margin-right: var(--spacing-sm);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .testimonials-grid {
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

            .testimonials-grid {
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
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Testimonials Content -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">All Testimonials</h2>
                <a href="add-testimonial.php" class="add-button">
                    <i class="fas fa-plus"></i> Add New Testimonial
                </a>
            </div>

            <?php if (count($testimonials) > 0): ?>
                <div class="testimonials-grid">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="testimonial-card">
                            <div class="testimonial-card-header">
                                <div class="testimonial-icon-container">
                                    <i class="fas fa-quote-left testimonial-icon"></i>
                                </div>
                                <h3 class="testimonial-title"><?= htmlspecialchars($testimonial['name']) ?></h3>
                            </div>
                            <div class="testimonial-card-body">
                                <?php if ($testimonial['image']): ?>
                                    <img 
    src="<?= !empty($testimonial['image']) 
        ? BASE_URL . '/Uploads/' . htmlspecialchars($testimonial['image']) 
        : BASE_URL . '/assets/images/default-testimonial.jpg' ?>" 
    class="testimonial-image" 
    alt="Testimonial" 
    onerror="this.src='<?= BASE_URL ?>/assets/images/default-testimonial.jpg'">                                <?php endif; ?>
                                <p class="testimonial-message"><?= htmlspecialchars($testimonial['message']) ?></p>
                                <div class="testimonial-meta">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Created: <?= date('M d, Y', strtotime($testimonial['created_at'])) ?></span>
                                </div>
                            </div>
                            <div class="testimonial-card-footer">
                                <a href="edit-testimonial.php?id=<?= $testimonial['id'] ?>" class="testimonial-action action-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?= $testimonial['id'] ?>" class="testimonial-action action-delete" onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <h3 class="empty-state-title">No Testimonials Found</h3>
                    <p class="empty-state-message">You haven't added any testimonials yet. Get started by adding your first testimonial.</p>
                    <a href="add-testimonial.php" class="add-button">
                        <i class="fas fa-plus"></i> Add Your First Testimonial
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>