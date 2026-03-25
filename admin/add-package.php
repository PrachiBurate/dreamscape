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

// Handle form submission
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $discount_price = !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null;
    $included = trim($_POST['included'] ?? '');
    $excluded = trim($_POST['excluded'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Generate slug from name
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

    // Validate required fields
    if (empty($name)) $errors[] = "Package name is required";
    if (empty($country)) $errors[] = "Country is required";
    if (empty($description)) $errors[] = "Description is required";
    if (empty($duration)) $errors[] = "Duration is required";
    if (empty($category)) $errors[] = "Category is required";

    if ($price <= 0) $errors[] = "Price must be greater than zero";
    

    // Check if slug already exists
    if (empty($errors)) {
        $existingPackage = $db->selectOne("SELECT id FROM packages WHERE slug = ?", [$slug]);
        if ($existingPackage) {
            $slug .= '-' . substr(md5(time()), 0, 5);
        }
    }

    // Handle featured image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../Uploads/packages/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp = $_FILES['featured_image']['tmp_name'];
        $file_name = $_FILES['featured_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_image = $slug . '-' . time() . '.' . $file_ext;
        $upload_path = $upload_dir . $unique_image;

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_ext, $allowed_ext)) {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed for the featured image";
        } else if (move_uploaded_file($file_tmp, $upload_path)) {
            $featured_image = 'Uploads/packages/' . $unique_image;
        } else {
            $errors[] = "Failed to upload the featured image";
        }
    } else {
        $errors[] = "Featured image is required";
    }

    // Handle country image upload
    $country_image = '';
    if (isset($_FILES['country_image']) && $_FILES['country_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../Uploads/packages/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp = $_FILES['country_image']['tmp_name'];
        $file_name = $_FILES['country_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_image = $slug . '-country-' . time() . '.' . $file_ext;
        $upload_path = $upload_dir . $unique_image;

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_ext, $allowed_ext)) {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed for the country image";
        } else if (move_uploaded_file($file_tmp, $upload_path)) {
            $country_image = 'Uploads/packages/' . $unique_image;
        } else {
            $errors[] = "Failed to upload the country image";
        }
    }

    // Handle highlights
    $highlights = [];
    $highlight_titles = $_POST['highlight_titles'] ?? [];
    $highlight_descs = $_POST['highlight_descs'] ?? [];
    for ($i = 0; $i < count($highlight_titles); $i++) {
        if (!empty($highlight_titles[$i]) && !empty($highlight_descs[$i])) {
            $highlights[] = ['title' => $highlight_titles[$i], 'desc' => $highlight_descs[$i]];
        }
    }

    // Handle destinations
    $destinations = [];
    $destination_names = $_POST['destination_names'] ?? [];
    $destination_details = $_POST['destination_details'] ?? [];
    $destination_attractions = $_POST['destination_attractions'] ?? [];
    for ($i = 0; $i < count($destination_names); $i++) {
        if (!empty($destination_names[$i]) && !empty($destination_details[$i])) {
            $attractions = array_filter(explode(',', $destination_attractions[$i] ?? ''));
            $destinations[] = [
                'name' => $destination_names[$i],
                'details' => $destination_details[$i],
                'attractions' => array_map('trim', $attractions)
            ];
        }
    }

    // Handle itinerary
    $itinerary = [];
    $itinerary_days = $_POST['itinerary_days'] ?? [];
    $itinerary_titles = $_POST['itinerary_titles'] ?? [];
    $itinerary_descs = $_POST['itinerary_descs'] ?? [];
    $itinerary_activities = $_POST['itinerary_activities'] ?? [];
    for ($i = 0; $i < count($itinerary_days); $i++) {
        if (!empty($itinerary_days[$i]) && !empty($itinerary_titles[$i]) && !empty($itinerary_descs[$i])) {
            $activities = array_filter(explode(',', $itinerary_activities[$i] ?? ''));
            $itinerary[] = [
                'day' => $itinerary_days[$i],
                'title' => $itinerary_titles[$i],
                'desc' => $itinerary_descs[$i],
                'activities' => array_map('trim', $activities)
            ];
        }
    }

    // Handle gallery (additional images)
    $gallery = [];
    $upload_dir = '../Uploads/packages/';
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (isset($_FILES['gallery_images']) && is_array($_FILES['gallery_images']['name'])) {
        $file_count = count($_FILES['gallery_images']['name']);
        
        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['gallery_images']['tmp_name'][$i];
                $file_name = $_FILES['gallery_images']['name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                if (!in_array($file_ext, $allowed_ext)) {
                    $errors[] = "Invalid file type for gallery image: $file_name. Only JPG, JPEG, PNG, and GIF are allowed.";
                    continue;
                }
                
                $unique_image = $slug . '-gallery-' . $i . '-' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $unique_image;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $gallery[] = ['path' => 'Uploads/packages/' . $unique_image, 'alt' => $file_name];
                } else {
                    $errors[] = "Failed to upload gallery image: $file_name";
                }
            } elseif ($_FILES['gallery_images']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                $errors[] = "Error uploading gallery image: " . $_FILES['gallery_images']['name'][$i];
            }
        }
    }

    // Handle reviews
    $reviews = [];
    $reviews_names = $_POST['reviews_names'] ?? [];
    $reviews_dates = $_POST['reviews_dates'] ?? [];
    $reviews_ratings = $_POST['reviews_ratings'] ?? [];
    $reviews_texts = $_POST['reviews_texts'] ?? [];
    $reviews_images = $_FILES['reviews_images'] ?? [];
    for ($i = 0; $i < count($reviews_names); $i++) {
        if (!empty($reviews_names[$i]) && !empty($reviews_dates[$i]) && !empty($reviews_ratings[$i]) && !empty($reviews_texts[$i])) {
            $review_image = '';
            if (isset($reviews_images['name'][$i]) && $reviews_images['error'][$i] === UPLOAD_ERR_OK) {
                $file_tmp = $reviews_images['tmp_name'][$i];
                $file_name = $reviews_images['name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $unique_image = $slug . '-review-' . $i . '-' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $unique_image;

                if (in_array($file_ext, $allowed_ext) && move_uploaded_file($file_tmp, $upload_path)) {
                    $review_image = 'Uploads/packages/' . $unique_image;
                }
            }
            $reviews[] = [
                'name' => $reviews_names[$i],
                'date' => $reviews_dates[$i],
                'rating' => (float)$reviews_ratings[$i],
                'text' => $reviews_texts[$i],
                'image' => $review_image
            ];
        }
    }

   // Insert package if no errors
// Insert package if no errors
if (empty($errors)) {
    try {
        // Get max ID for new package
        $maxIdResult = $db->selectOne("SELECT MAX(id) as max_id FROM packages");
        
        $newId = 1; // Default if table is empty
        if ($maxIdResult && isset($maxIdResult['max_id']) && !empty($maxIdResult['max_id'])) {
            $newId = (int)$maxIdResult['max_id'] + 1;
        }
        
        $packageData = [
            'id' => $newId, // Explicitly set the ID
            'name' => $name,
            'slug' => $slug,
            'country' => $country,
             'category' => $category,   // ✅ NEW FIELD
            'country_image' => $country_image,
            'description' => $description,
            'full_description' => $full_description,
            'duration' => $duration,
            'price' => $price,
            'discount_price' => $discount_price,
            'included' => $included,
            'excluded' => $excluded,
            'itinerary' => json_encode($itinerary),
            'featured_image' => $featured_image,
            'is_featured' => $is_featured,
            'highlights' => json_encode($highlights),
            'destinations' => json_encode($destinations),
            'gallery' => json_encode($gallery),
            'reviews' => json_encode($reviews)
        ];

        $db->insert('packages', $packageData);
        $_SESSION['success'] = "Package added successfully with ID: " . $newId . " and " . count($gallery) . " gallery images!";
        redirect("packages.php");
    } catch (Exception $e) {
        $errors[] = "Failed to add package: " . $e->getMessage();
    }
}
}

$pageTitle = 'Add Package';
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

        /* Form Section Styles */
        .form-section {
            background-color: var(--background);
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
            margin-bottom: var(--spacing-lg);
        }

        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-label {
            display: block;
            margin-bottom: var(--spacing-xs);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 14px;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(238, 196, 30, 0.2);
            outline: none;
        }

        .textarea-tall {
            min-height: 150px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-label input {
            margin-right: var(--spacing-sm);
        }

        .helper-text {
            font-size: 12px;
            color: var(--text-light);
            margin-top: var(--spacing-xs);
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            display: none;
            margin-top: var(--spacing-sm);
            border-radius: var(--border-radius-sm);
        }

        .package-flag {
            max-width: 100px;
            max-height: 100px;
            display: none;
            margin-top: var(--spacing-sm);
            border-radius: var(--border-radius-sm);
        }

        #gallery-preview img {
            object-fit: cover;
            border: 1px solid var(--border-color);
            max-width: 100px;
            max-height: 100px;
        }

        .dynamic-field {
            margin-bottom: var(--spacing-sm);
            padding: var(--spacing-sm);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
        }

        .dynamic-field input,
        .dynamic-field textarea,
        .dynamic-field .form-control {
            margin-bottom: var(--spacing-xs);
        }

        /* Button Styles */
        .btn {
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: var(--transition);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #d4b01a;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }

        /* Alert Styles */
        .alert {
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive Design */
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
                gap: var(--spacing-sm);
                align-items: flex-start;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 480px) {
            .form-label {
                font-size: 14px;
            }

            .form-control {
                font-size: 12px;
                padding: 8px 10px;
            }

            .btn {
                padding: 6px 12px;
                font-size: 12px;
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
            <h1 class="page-title">Add New Package</h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Package has been added successfully! <a href="packages.php">View all packages</a>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <ul style="margin-bottom: 0;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-label">Package Name*</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country" class="form-label">Country*</label>
                            <input type="text" id="country" name="country" class="form-control" value="<?= isset($_POST['country']) ? htmlspecialchars($_POST['country']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="country_image" class="form-label">Country Image</label>
                            <input type="file" id="country_image" name="country_image" class="form-control" accept="image/*">
                            <div class="helper-text">Upload country flag or representative image (recommended size: 100x100px)</div>
                            <img id="preview_country" class="package-flag" src="#" alt="Country image preview">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
    <div class="form-group">
        <label for="category" class="form-label">Category*</label>
        <select name="category" id="category" class="form-control" required>
            <option value="">-- Select Category --</option>
            <option value="International" <?= (($_POST['category'] ?? '') == 'International') ? 'selected' : '' ?>>International</option>
            <option value="Domestic" <?= (($_POST['category'] ?? '') == 'Domestic') ? 'selected' : '' ?>>Domestic</option>
        </select>
    </div>
</div>

                
                <div class="form-group">
                    <label for="description" class="form-label">Short Description*</label>
                    <textarea id="description" name="description" class="form-control" required><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
                    <div class="helper-text">A brief description that will appear on package cards (150-200 characters recommended)</div>
                </div>
                
                <div class="form-group">
                    <label for="full_description" class="form-label">Full Description</label>
                    <textarea id="full_description" name="full_description" class="form-control textarea-tall"><?= isset($_POST['full_description']) ? htmlspecialchars($_POST['full_description']) : '' ?></textarea>
                    <div class="helper-text">Detailed description for the package detail page</div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="duration" class="form-label">Duration*</label>
                            <input type="text" id="duration" name="duration" class="form-control" placeholder="e.g. 7 days, 6 nights" value="<?= isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="price" class="form-label">Price ($)*</label>
                            <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="discount_price" class="form-label">Discount Price ($)</label>
                            <input type="number" id="discount_price" name="discount_price" class="form-control" min="0" step="0.01" value="<?= isset($_POST['discount_price']) ? htmlspecialchars($_POST['discount_price']) : '' ?>">
                            <div class="helper-text">Leave empty if no discount</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="included" class="form-label">What's Included</label>
                            <textarea id="included" name="included" class="form-control"><?= isset($_POST['included']) ? htmlspecialchars($_POST['included']) : '' ?></textarea>
                            <div class="helper-text">List items separated by new lines</div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="excluded" class="form-label">What's Excluded</label>
                            <textarea id="excluded" name="excluded" class="form-control"><?= isset($_POST['excluded']) ? htmlspecialchars($_POST['excluded']) : '' ?></textarea>
                            <div class="helper-text">List items separated by new lines</div>
                        </div>
                    </div>
                </div>
                
                <!-- Highlights -->
                <div class="form-group">
                    <label class="form-label">Highlights</label>
                    <div id="highlights-container">
                        <div class="dynamic-field highlight-field">
                            <input type="text" name="highlight_titles[]" class="form-control" placeholder="Title">
                            <textarea name="highlight_descs[]" class="form-control" placeholder="Description"></textarea>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" onclick="addHighlightField()">Add Highlight</button>
                </div>

                <!-- Destinations -->
                <div class="form-group">
                    <label class="form-label">Destinations</label>
                    <div id="destinations-container">
                        <div class="dynamic-field destination-field">
                            <input type="text" name="destination_names[]" class="form-control" placeholder="Name">
                            <input type="text" name="destination_details[]" class="form-control" placeholder="Details (e.g., Landmark • Half-day Visit)">
                            <input type="text" name="destination_attractions[]" class="form-control" placeholder="Attractions (comma-separated)">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" onclick="addDestinationField()">Add Destination</button>
                </div>

                <!-- Itinerary -->
                <div class="form-group">
                    <label class="form-label">Itinerary</label>
                    <div id="itinerary-container">
                        <div class="dynamic-field itinerary-field">
                            <input type="number" name="itinerary_days[]" class="form-control" placeholder="Day">
                            <input type="text" name="itinerary_titles[]" class="form-control" placeholder="Title">
                            <textarea name="itinerary_descs[]" class="form-control" placeholder="Description"></textarea>
                            <input type="text" name="itinerary_activities[]" class="form-control" placeholder="Activities (comma-separated)">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" onclick="addItineraryField()">Add Itinerary Item</button>
                </div>
                
                <div class="form-group">
                    <label for="featured_image" class="form-label">Featured Image*</label>
                    <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*" required>
                    <div class="helper-text">Main image for the package (recommended size: 800x600px)</div>
                    <img id="preview_featured" class="preview-image" src="#" alt="Featured image preview">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Gallery Images</label>
                    <input type="file" name="gallery_images[]" id="gallery_images" class="form-control" accept="image/*" multiple>
                    <div class="helper-text">Select multiple images for the gallery (JPG, JPEG, PNG, GIF; max 5MB each)</div>
                    <div id="gallery-preview" style="margin-top: var(--spacing-sm); display: flex; flex-wrap: wrap; gap: var(--spacing-sm);"></div>
                </div>
                
                <!-- Reviews -->
                <div class="form-group">
                    <label class="form-label">Reviews</label>
                    <div id="reviews-container">
                        <div class="dynamic-field review-field">
                            <input type="text" name="reviews_names[]" class="form-control" placeholder="Name">
                            <input type="text" name="reviews_dates[]" class="form-control" placeholder="Date (e.g., June 2023)">
                            <input type="number" step="0.5" min="1" max="5" name="reviews_ratings[]" class="form-control" placeholder="Rating (1-5)">
                            <textarea name="reviews_texts[]" class="form-control" placeholder="Review Text"></textarea>
                            <input type="file" name="reviews_images[]" class="form-control" accept="image/*">
                            <div class="helper-text">Upload reviewer image (optional)</div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" onclick="addReviewField()">Add Review</button>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
                        Feature this package on homepage
                    </label>
                </div>
                
                <div class="form-group" style="margin-top: var(--spacing-lg);">
                    <button type="submit" class="btn btn-primary">Add Package</button>
                    <a href="packages.php" class="btn btn-secondary" style="margin-left: var(--spacing-sm);">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview featured image when selected
        document.getElementById('featured_image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview_featured');
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview country image when selected
        document.getElementById('country_image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview_country');
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview gallery images
        document.getElementById('gallery_images').addEventListener('change', function(e) {
            const previewContainer = document.getElementById('gallery-preview');
            previewContainer.innerHTML = ''; // Clear previous previews
            const maxFiles = 10; // Maximum number of files allowed
            const maxSize = 5 * 1024 * 1024; // 5MB per file

            const files = e.target.files;
            if (files.length > maxFiles) {
                alert(`Please select no more than ${maxFiles} images.`);
                e.target.value = '';
                previewContainer.innerHTML = '';
                return;
            }

            for (let file of files) {
                if (file.size > maxSize) {
                    alert(`File ${file.name} is too large. Maximum size is 5MB.`);
                    e.target.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = file.name;
                        img.style.maxWidth = '100px';
                        img.style.maxHeight = '100px';
                        img.style.borderRadius = 'var(--border-radius-sm)';
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            }
        });

        // Dynamic field addition functions
        function addHighlightField() {
            const container = document.getElementById('highlights-container');
            const div = document.createElement('div');
            div.className = 'dynamic-field highlight-field';
            div.innerHTML = `
                <input type="text" name="highlight_titles[]" class="form-control" placeholder="Title">
                <textarea name="highlight_descs[]" class="form-control" placeholder="Description"></textarea>
            `;
            container.appendChild(div);
        }

        function addDestinationField() {
            const container = document.getElementById('destinations-container');
            const div = document.createElement('div');
            div.className = 'dynamic-field destination-field';
            div.innerHTML = `
                <input type="text" name="destination_names[]" class="form-control" placeholder="Name">
                <input type="text" name="destination_details[]" class="form-control" placeholder="Details (e.g., Landmark • Half-day Visit)">
                <input type="text" name="destination_attractions[]" class="form-control" placeholder="Attractions (comma-separated)">
            `;
            container.appendChild(div);
        }

        function addItineraryField() {
            const container = document.getElementById('itinerary-container');
            const div = document.createElement('div');
            div.className = 'dynamic-field itinerary-field';
            div.innerHTML = `
                <input type="number" name="itinerary_days[]" class="form-control" placeholder="Day">
                <input type="text" name="itinerary_titles[]" class="form-control" placeholder="Title">
                <textarea name="itinerary_descs[]" class="form-control" placeholder="Description"></textarea>
                <input type="text" name="itinerary_activities[]" class="form-control" placeholder="Activities (comma-separated)">
            `;
            container.appendChild(div);
        }

        function addReviewField() {
            const container = document.getElementById('reviews-container');
            const div = document.createElement('div');
            div.className = 'dynamic-field review-field';
            div.innerHTML = `
                <input type="text" name="reviews_names[]" class="form-control" placeholder="Name">
                <input type="text" name="reviews_dates[]" class="form-control" placeholder="Date (e.g., June 2023)">
                <input type="number" step="0.5" min="1" max="5" name="reviews_ratings[]" class="form-control" placeholder="Rating (1-5)">
                <textarea name="reviews_texts[]" class="form-control" placeholder="Review Text"></textarea>
                <input type="file" name="reviews_images[]" class="form-control" accept="image/*">
                <div class="helper-text">Upload reviewer image (optional)</div>
            `;
            container.appendChild(div);
        }
    </script>
</body>
</html>