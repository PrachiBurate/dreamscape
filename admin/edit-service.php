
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

// Initialize service_id
$service_id = null;

// Validate ID on initial GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        $_SESSION['error'] = "Invalid service ID";
        redirect("services.php");
    }
    $service_id = (int)$_GET['id'];
}

// Validate ID on POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['service_id']) || !is_numeric($_POST['service_id'])) {
        $_SESSION['error'] = "Invalid service ID";
        redirect("services.php");
    }
    $service_id = (int)$_POST['service_id'];
}

// Get service details
try {
    $service = $db->select("SELECT * FROM services WHERE id = :id", ['id' => $service_id]);
    
    if (empty($service)) {
        $_SESSION['error'] = "Service not found";
        redirect("services.php");
    }
    
    $service = $service[0];
} catch (Exception $e) {
    $_SESSION['error'] = "Error fetching service: " . $e->getMessage();
    redirect("services.php");
}

// Process form submission
// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? '');
    $order_number = (int)($_POST['order_number'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Validate input
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Title is required";
    }
    
    if (empty($description)) {
        $errors[] = "Description is required";
    }
    
    if (empty($icon)) {
        $errors[] = "Icon class is required";
    }
    
    // If no errors, update in database
    if (empty($errors)) {
        try {
            // Add this debug line right before the update
            error_log("Submitted data: " . print_r($_POST, true));
            
            $data = [
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                // 'order_number' => $order_number,
                'status' => $status
            ];
            
            $db->update('services', $data, "id = :id", ['id' => $service_id]);
            
            $_SESSION['success'] = "Service updated successfully!";
            redirect("services.php");
        } catch (Exception $e) {
            $error_message = "Failed to update service: " . $e->getMessage();
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// Use the same icon list as add-service.php
$popular_icons = [
    'lni lni-plane',
    'lni lni-car-alt',
    'lni lni-ship',
    'lni lni-apartment',
    'lni lni-ticket',
    'lni lni-travel',
    'lni lni-restaurant',
    'lni lni-map',
    'lni lni-hotel',
    'lni lni-taxi',
    'lni lni-train',
    'lni lni-bus',
    'lni lni-beach',
    'lni lni-compass',
    'lni lni-rocket',
    'lni lni-luggage',
    'lni lni-passport',
    'lni lni-camera',
    'lni lni-map-marker',
    'lni lni-umbrella',
    'lni lni-backpack',
    'lni lni-world',
    'lni lni-anchor',
    'lni lni-hot-air-balloon'
];

$pageTitle = 'Edit Service';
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
        
        /* Icon selection styles */
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }
        
        .icon-item {
            border: 1px solid #ddd;
            border-radius: 4px;
            height: 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 5px;
            position: relative;
        }
        
        .icon-item:hover {
            background-color: #f9f9f9;
            transform: translateY(-2px);
        }
        
        .icon-item.selected {
            background-color: #fff8e1;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px var(--primary);
        }
        
        .icon-item i {
            font-size: 24px;
            margin-bottom: 5px;
            color: #333;
        }
        
        .icon-item .icon-name {
            font-size: 10px;
            text-align: center;
            color: #777;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        
        .icon-item .fallback {
            font-size: 10px;
            color: #999;
            text-align: center;
        }
        
        /* Icon preview styles */
        .icon-preview {
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 60px;
        }
        
        .icon-preview i {
            font-size: 32px;
            color: #333;
        }
        
        .icon-preview-text {
            font-size: 14px;
            color: #333;
        }
        
        .icon-preview-empty {
            color: #777;
            font-style: italic;
        }
        
        /* Form styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px 12px;
            width: 100%;
            font-family: 'Poppins', sans-serif;
        }
        
        .custom-control {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .custom-control-input {
            margin-right: 10px;
        }
        
        .custom-control-label {
            font-weight: 500;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
            color: #333;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background-color: #d4ae18;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        /* Responsive design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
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
                gap: 10px;
                align-items: flex-start;
            }
            
            .user-info {
                width: 100%;
                justify-content: space-between;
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
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
        <?php endif; ?>
        
        <!-- Edit Service Form -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Edit Service</h2>
                <a href="services.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Services
                </a>
            </div>
            
            <form method="POST" action="edit-service.php">
                <input type="hidden" name="service_id" value="<?= htmlspecialchars($service_id) ?>">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="title">Service Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" required value="<?= htmlspecialchars($service['title']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($service['description']) ?></textarea>
                        </div>
                        <div class="form-group">
    <label for="icon">Icon Class <span class="text-danger">*</span></label>
    <input type="text" class="form-control" id="icon" name="icon" required value="<?= htmlspecialchars($service['icon'] ?? '') ?>">
    <small class="form-text text-muted">Enter a LineIcons class name (e.g., "lni lni-plane")</small>
    <div class="icon-preview" id="iconPreview">
        <i id="previewIcon" class="<?= htmlspecialchars($service['icon'] ?? '') ?>"></i>
        <span id="previewText" class="icon-preview-text"><?= empty($service['icon']) ? 'No icon selected' : htmlspecialchars($service['icon'] ?? '') ?></span>
    </div>
</div>             <div class="form-group">
                            <label for="order_number">Order Number</label>
                            <input type="number" class="form-control" id="order_number" name="order_number" value="<?= htmlspecialchars($service['order_number'] ?? '') ?>">                            <small class="form-text text-muted">Lower numbers appear first</small>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="status" name="status" <?= $service['status'] ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="status">Active</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Service
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Select an Icon</h5>
                            </div>
                            <div class="card-body">
                           
                            <div class="icon-grid">
    <?php foreach ($popular_icons as $icon_class): ?>
        <div class="icon-item" data-icon="<?= $icon_class ?>">
            <i class="<?= $icon_class ?>"></i>
            <div class="icon-name"><?= str_replace('lni lni-', '', $icon_class) ?></div>
        </div>
    <?php endforeach; ?>
</div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
$(document).ready(function() {
    // Set initial selected icon
    const currentIcon = "<?= htmlspecialchars($service['icon'] ?? '') ?>";
    console.log("Current icon:", currentIcon);
    
    // Mark the current icon as selected on page load
    if(currentIcon) {
        $('.icon-item').each(function() {
            if($(this).data('icon') === currentIcon) {
                $(this).addClass('selected');
                console.log("Found and selected:", $(this).data('icon'));
            }
        });
    }
    
    // Icon selection
    $('.icon-item').click(function() {
        const iconClass = $(this).data('icon');
        console.log("Icon clicked:", iconClass);
        
        // Update input field
        $('#icon').val(iconClass);
        console.log("Updated input value to:", $('#icon').val());
        
        // Update selection visual
        $('.icon-item').removeClass('selected');
        $(this).addClass('selected');
        
        // Update preview
        $('#previewIcon').attr('class', iconClass);
        $('#previewText').text(iconClass).removeClass('icon-preview-empty');
    });
    
    // On form submit, log the icon value for debugging
    $('form').on('submit', function() {
        console.log("Form submitted with icon:", $('#icon').val());
        return true;
    });
});
</script>
</body>
</html>