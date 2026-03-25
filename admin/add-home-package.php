<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php'; 

// Check if user is logged in and session is valid
if (!isLoggedIn() || !isset($_SESSION['admin_id'])) {
    redirect("login.php");
}

// Initialize variables
$package = [
    'id' => '',
    'title' => '',
    'description' => '',
    'image' => '',
    'days' => '',
    'nights' => '',
    'reviews' => 0,
    'price' => '',
    'price_text' => '',
    'is_featured' => 0
];
$errors = [];
$is_edit = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $is_edit = true;
    $package_id = intval($_GET['id']);
    try {
        $result = $db->selectOne("SELECT * FROM home_packages WHERE id = ?", [$package_id]);
        if ($result) {
            $package = $result;
        } else {
            $_SESSION['error'] = "Package not found.";
            redirect("home-packages.php");
        }
    } catch (Exception $e) {
        error_log("Error fetching package: " . $e->getMessage());
        $_SESSION['error'] = "Error fetching package: " . $e->getMessage();
        redirect("home-packages.php");
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $package['title'] = trim($_POST['title'] ?? '');
    $package['description'] = trim($_POST['description'] ?? '');
    $package['days'] = intval($_POST['days'] ?? 0);
    $package['nights'] = intval($_POST['nights'] ?? 0);
    $package['reviews'] = intval($_POST['reviews'] ?? 0);
    $package['price'] = floatval($_POST['price'] ?? 0);
    $package['price_text'] = trim($_POST['price_text'] ?? '');
    $package['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;

    // Validation
    if (empty($package['title'])) {
        $errors[] = "Title is required.";
    }
    if (empty($package['description'])) {
        $errors[] = "Description is required.";
    }
    if ($package['days'] <= 0) {
        $errors[] = "Days must be greater than 0.";
    }
    if ($package['nights'] <= 0) {
        $errors[] = "Nights must be greater than 0.";
    }
    if ($package['price'] <= 0) {
        $errors[] = "Price must be greater than 0.";
    }
    if (empty($package['price_text'])) {
        $errors[] = "Price text is required.";
    }

    // Handle image upload
    if ($is_edit && !isset($_FILES['image']['name']) && !empty($package['image'])) {
        // Keep existing image if no new file is uploaded during edit
        $package['image'] = $package['image'];
    } elseif (isset($_FILES['image']['name']) && $_FILES['image']['name'] !== '') {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        $upload_dir = '../Uploads/';
        $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $upload_path = $upload_dir . $file_name;
        $image_path = 'Uploads/' . $file_name;

        // Validate file
        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            $errors[] = "Only JPEG, PNG, and GIF images are allowed.";
        }
        if ($_FILES['image']['size'] > $max_size) {
            $errors[] = "Image size must not exceed 5MB.";
        }
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading image: " . $_FILES['image']['error'];
        }

        // Ensure upload directory exists and is writable
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0755, true)) {
                $errors[] = "Failed to create upload directory.";
            }
        }
        if (!is_writable($upload_dir)) {
            $errors[] = "Upload directory is not writable.";
        }

        // Move uploaded file
        if (empty($errors)) {
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $errors[] = "Failed to upload image.";
            } else {
                $package['image'] = $image_path;
                // Delete old image on update
                if ($is_edit && !empty($result['image'])) {
                    $old_image = '../' . $result['image'];
                    if (file_exists($old_image)) {
                        unlink($old_image);
                    }
                }
            }
        }
    } elseif (!$is_edit) {
        $errors[] = "Image is required.";
    }

    if (empty($errors)) {
        try {
            $data = [
                'title' => $package['title'],
                'description' => $package['description'],
                'image' => $package['image'],
                'days' => $package['days'],
                'nights' => $package['nights'],
                'reviews' => $package['reviews'],
                'price' => $package['price'],
                'price_text' => $package['price_text'],
                'is_featured' => $package['is_featured']
            ];
            
            if ($is_edit) {
                $db->update("home_packages", $data, "id = :id", ['id' => $package_id]);
                $_SESSION['success'] = "Home package updated successfully.";
            } else {
                $db->insert("home_packages", $data);
                $_SESSION['success'] = "Home package added successfully.";
            }
            redirect("home-packages.php");
        } catch (Exception $e) {
            error_log("Error saving package: " . $e->getMessage());
            $errors[] = "Error saving package: " . $e->getMessage();
        }
    }
}

$pageTitle = $is_edit ? 'Edit Home Package' : 'Add Home Package';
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

        .btn-secondary {
            background-color: var(--text-light);
            border-color: var(--text-light);
            color: var(--background);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-control {
            border-radius: var(--border-radius-sm);
            padding: var(--spacing-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 8px rgba(238, 196, 30, 0.2);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .form-check-label {
            font-size: 14px;
            cursor: pointer;
        }

        .custom-file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .custom-file-input {
            display: none;
        }

        .custom-file-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-sm);
            background-color: var(--background);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            font-size: 14px;
            color: var(--text-dark);
            transition: var(--transition);
            text-align: center;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .custom-file-label:hover {
            background-color: var(--background-alt);
            border-color: var(--primary);
        }

        .custom-file-label i {
            margin-right: var(--spacing-xs);
        }

        .image-thumbnail {
            max-width: 80px;
            height: auto;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            display: block;
            object-fit: cover;
            margin-top: var(--spacing-sm);
        }

        .image-thumbnail:hover {
            transform: scale(1.05);
            box-shadow: var(--box-shadow);
        }

        .image-preview {
            max-width: 80px;
            height: auto;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--border-color);
            margin-top: var(--spacing-sm);
            display: none;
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

            .row {
                flex-direction: column;
                gap: var(--spacing-sm);
            }

            .image-thumbnail, .image-preview {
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

            .form-control {
                font-size: 12px;
            }

            .custom-file-label {
                font-size: 12px;
            }

            .image-thumbnail, .image-preview {
                max-width: 50px;
                height: 40px;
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
            <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Package Form -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title"><?= htmlspecialchars($pageTitle) ?></h2>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($package['title']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="custom-file-upload">
                                <input type="file" class="custom-file-input" id="image" name="image" accept="image/jpeg,image/png,image/gif" <?= $is_edit ? '' : 'required' ?>>
                                <label class="custom-file-label" for="image"><i class="fas fa-upload"></i> Choose image...</label>
                            </div>
                            <?php if ($is_edit && !empty($package['image'])): ?>
                                <?php
                                $image_path = trim($package['image']);
                                $image_path = ltrim($image_path, '/\\');
                                $full_image_path = '../' . $image_path;
                                $image_url = rtrim(BASE_URL, '/') . '/' . $image_path;
                                ?>
                                <?php if (file_exists($full_image_path)): ?>
                                    <img src="<?= htmlspecialchars($image_url) ?>" alt="Current Image" class="image-thumbnail">
                                <?php else: ?>
                                    <div class="image-placeholder">Image Not Found</div>
                                    <?php error_log("Edit image not found at: $full_image_path"); ?>
                                <?php endif; ?>
                            <?php endif; ?>
                            <img id="image-preview" class="image-preview" alt="Image Preview">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required><?= htmlspecialchars($package['description']) ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="days">Days</label>
                            <input type="number" class="form-control" id="days" name="days" value="<?= htmlspecialchars($package['days']) ?>" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nights">Nights</label>
                            <input type="number" class="form-control" id="nights" name="nights" value="<?= htmlspecialchars($package['nights']) ?>" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="number" class="form-control" id="price" name="price" value="<?= htmlspecialchars($package['price']) ?>" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="price_text">Price Text (e.g., per night/trip)</label>
                            <input type="text" class="form-control" id="price_text" name="price_text" value="<?= htmlspecialchars($package['price_text']) ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="reviews">Reviews</label>
                            <input type="number" class="form-control" id="reviews" name="reviews" value="<?= htmlspecialchars($package['reviews']) ?>" min="0">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" <?= $package['is_featured'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_featured">Featured</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><?= $is_edit ? 'Update Package' : 'Add Package' ?></button>
                <a href="home-packages.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update file input label and show preview
        $('#image').on('change', function() {
            var fileName = this.files[0] ? this.files[0].name : 'Choose image...';
            $(this).next('.custom-file-label').html('<i class="fas fa-upload"></i> ' + fileName);

            // Show preview of selected image
            var preview = $('#image-preview');
            preview.hide();
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.attr('src', e.target.result).show();
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
</body>
</html>