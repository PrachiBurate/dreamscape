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

// Get package ID from URL
$package_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch the package
try {
    $package = $db->select("SELECT * FROM packages WHERE id = ?", [$package_id]);
    if (empty($package)) {
        $_SESSION['error'] = "Package not found.";
        redirect("packages.php");
    }
    $package = $package[0];
} catch (Exception $e) {
    $_SESSION['error'] = "Error fetching package: " . $e->getMessage();
    redirect("packages.php");
}

// Decode JSON fields
$highlights = isset($package['highlights']) ? json_decode($package['highlights'], true) ?? [] : [];
$destinations = isset($package['destinations']) ? json_decode($package['destinations'], true) ?? [] : [];
$gallery = isset($package['gallery']) ? json_decode($package['gallery'], true) ?? [] : [];
$reviews = isset($package['reviews']) ? json_decode($package['reviews'], true) ?? [] : [];

// Handle itinerary: Convert TEXT to JSON if needed
$itinerary = [];
if (isset($package['itinerary']) && !empty($package['itinerary'])) {
    // If itinerary is stored as JSON (future state), decode it
    if (json_decode($package['itinerary'], true)) {
        $itinerary = json_decode($package['itinerary'], true);
    } else {
        // If itinerary is stored as TEXT, convert to JSON array
        $lines = explode("\n", $package['itinerary']);
        $itinerary = array_map(function($line, $index) {
            return [
                'day' => "Day " . ($index + 1),
                'title' => "Day " . ($index + 1),
                'desc' => trim($line),
                'activities' => []
            ];
        }, $lines, array_keys($lines));
    }
}

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $discount_price = !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null;
    $included = trim($_POST['included'] ?? '');
    $excluded = trim($_POST['excluded'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Validate required fields
    if (empty($name)) $errors[] = "Package name is required";
    if (empty($slug)) $errors[] = "Slug is required";
    if (empty($country)) $errors[] = "Country is required";
    if (empty($description)) $errors[] = "Description is required";
    if (empty($duration)) $errors[] = "Duration is required";
    if (empty($category)) $errors[] = "Category is required";
    if ($price <= 0) $errors[] = "Price must be greater than zero";
    

    // Handle featured image
    $featured_image = $package['featured_image']; // Retain existing image by default
    // Handle country image
// Define upload directory and allowed extensions
$upload_dir = '../Uploads/packages/';
$allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

// Handle country image
$country_image = $package['country_image'] ?? ''; // Retain existing image by default
if (isset($_FILES['country_image']) && $_FILES['country_image']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['country_image']['tmp_name'];
    $file_name = $_FILES['country_image']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $unique_image = $slug . '-country-' . time() . '.' . $file_ext;
    $upload_path = $upload_dir . $unique_image;

    if (!in_array($file_ext, $allowed_ext)) {
        $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed for the country image";
    } else if (move_uploaded_file($file_tmp, $upload_path)) {
        $country_image = 'Uploads/packages/' . $unique_image;
        // Optionally delete old country image
        if (!empty($package['country_image']) && file_exists('../' . $package['country_image'])) {
            unlink('../' . $package['country_image']);
        }
    } else {
        $errors[] = "Failed to upload the country image";
    }
}
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['featured_image']['tmp_name'];
        $file_name = $_FILES['featured_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_image = $slug . '-featured-' . time() . '.' . $file_ext;
        $upload_path = $upload_dir . $unique_image;

        if (!in_array($file_ext, $allowed_ext)) {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed for the featured image";
        } else if (move_uploaded_file($file_tmp, $upload_path)) {
            $featured_image = 'Uploads/packages/' . $unique_image;
            // Optionally delete old featured image
            if ($package['featured_image'] && file_exists('../' . $package['featured_image'])) {
                unlink('../' . $package['featured_image']);
            }
        } else {
            $errors[] = "Failed to upload the featured image";
        }
    }

    // Handle highlights
    $highlight_titles = $_POST['highlight_titles'] ?? [];
    $highlight_descs = $_POST['highlight_descs'] ?? [];
    $new_highlights = [];
    for ($i = 0; $i < count($highlight_titles); $i++) {
        if (!empty($highlight_titles[$i]) && !empty($highlight_descs[$i])) {
            $new_highlights[] = ['title' => $highlight_titles[$i], 'desc' => $highlight_descs[$i]];
        }
    }

    // Handle destinations
    $destination_names = $_POST['destination_names'] ?? [];
    $destination_details = $_POST['destination_details'] ?? [];
    $destination_attractions = $_POST['destination_attractions'] ?? [];
    $new_destinations = [];
    for ($i = 0; $i < count($destination_names); $i++) {
        if (!empty($destination_names[$i]) && !empty($destination_details[$i])) {
            $attractions = array_filter(explode(',', $destination_attractions[$i] ?? ''));
            $new_destinations[] = [
                'name' => $destination_names[$i],
                'details' => $destination_details[$i],
                'attractions' => array_map('trim', $attractions)
            ];
        }
    }

    // Handle itinerary
    $itinerary_days = $_POST['itinerary_days'] ?? [];
    $itinerary_titles = $_POST['itinerary_titles'] ?? [];
    $itinerary_descs = $_POST['itinerary_descs'] ?? [];
    $itinerary_activities = $_POST['itinerary_activities'] ?? [];
    $new_itinerary = [];
    for ($i = 0; $i < count($itinerary_days); $i++) {
        if (!empty($itinerary_days[$i]) && !empty($itinerary_titles[$i]) && !empty($itinerary_descs[$i])) {
            $activities = array_filter(explode(',', $itinerary_activities[$i] ?? ''));
            $new_itinerary[] = [
                'day' => $itinerary_days[$i],
                'title' => $itinerary_titles[$i],
                'desc' => $itinerary_descs[$i],
                'activities' => array_map('trim', $activities)
            ];
        }
    }

    // Handle gallery
    $new_gallery = $gallery; // Retain existing gallery images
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
                
                $unique_image = $slug . '-gallery-' . ($i + count($new_gallery)) . '-' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $unique_image;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $new_gallery[] = ['path' => 'Uploads/packages/' . $unique_image, 'alt' => $file_name];
                } else {
                    $errors[] = "Failed to upload gallery image: $file_name";
                }
            } elseif ($_FILES['gallery_images']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                $errors[] = "Error uploading gallery image: " . $_FILES['gallery_images']['name'][$i];
            }
        }
    }

    // Handle reviews
  // Handle reviews
$reviews_names = $_POST['reviews_names'] ?? [];
$reviews_dates = $_POST['reviews_dates'] ?? [];
$reviews_ratings = $_POST['reviews_ratings'] ?? [];
$reviews_texts = $_POST['reviews_texts'] ?? [];
$reviews_images = $_FILES['reviews_images'] ?? []; // Add this line to handle file uploads
$new_reviews = [];

for ($i = 0; $i < count($reviews_names); $i++) {
    if (!empty($reviews_names[$i]) && !empty($reviews_dates[$i]) && !empty($reviews_ratings[$i]) && !empty($reviews_texts[$i])) {
        // Get existing image if this is an existing review
        $reviewer_image = '';
        if (isset($reviews[$i]) && isset($reviews[$i]['image'])) {
            $reviewer_image = $reviews[$i]['image']; // Keep existing image
        }
        
        // Process new image if uploaded
        if (isset($reviews_images['name'][$i]) && $reviews_images['error'][$i] === UPLOAD_ERR_OK) {
            $file_tmp = $reviews_images['tmp_name'][$i];
            $file_name = $reviews_images['name'][$i];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $unique_image = $slug . '-reviewer-' . $i . '-' . time() . '.' . $file_ext;
            $upload_path = $upload_dir . $unique_image;
            
            if (in_array($file_ext, $allowed_ext) && move_uploaded_file($file_tmp, $upload_path)) {
                // If there was an existing image, delete it
                if (!empty($reviewer_image) && file_exists('../' . $reviewer_image)) {
                    unlink('../' . $reviewer_image);
                }
                $reviewer_image = 'Uploads/packages/' . $unique_image;
            }
        }
        
        $new_reviews[] = [
            'name' => $reviews_names[$i],
            'date' => $reviews_dates[$i],
            'rating' => (float)$reviews_ratings[$i],
            'text' => $reviews_texts[$i],
            'image' => $reviewer_image // Add this line to include the image
        ];
    }
}

    // Update the package in the database if no errors
    if (empty($errors)) {
        try {
            // $query = "UPDATE packages SET name = ?, slug = ?, country = ?, country_image = ?, description = ?, full_description = ?, price = ?, duration = ?, discount_price = ?, included = ?, excluded = ?, itinerary = ?, featured_image = ?, highlights = ?, destinations = ?, gallery = ?, reviews = ?, is_featured = ? WHERE id = ?";
            $query = "UPDATE packages SET 
name = ?, 
slug = ?, 
country = ?, 
category = ?, 
country_image = ?, 
description = ?, 
full_description = ?, 
price = ?, 
duration = ?, 
discount_price = ?, 
included = ?, 
excluded = ?, 
itinerary = ?, 
featured_image = ?, 
highlights = ?, 
destinations = ?, 
gallery = ?, 
reviews = ?, 
is_featured = ? 
WHERE id = ?";

            // $params = [
            //     $name, $slug, $country, $country_image, $description, $full_description, (float)$price, $duration, $discount_price ? (float)$discount_price : null,
            //     $included, $excluded, json_encode($new_itinerary), $featured_image,
            //     json_encode($new_highlights), json_encode($new_destinations), json_encode($new_gallery), json_encode($new_reviews), $is_featured, $package_id
            // ];
            
            $params = [
    $name,
    $slug,
    $country,
    $category,
    $country_image,
    $description,
    $full_description,
    (float)$price,
    $duration,
    $discount_price ? (float)$discount_price : null,
    $included,
    $excluded,
    json_encode($new_itinerary),
    $featured_image,
    json_encode($new_highlights),
    json_encode($new_destinations),
    json_encode($new_gallery),
    json_encode($new_reviews),
    $is_featured,
    $package_id
];

            $db->query($query, $params);
            $_SESSION['success'] = "Package updated successfully with " . count($new_gallery) . " gallery images.";
            redirect("packages.php");
        } catch (Exception $e) {
            $errors[] = "Error updating package: " . $e->getMessage();
        }
    }
}

$pageTitle = 'Edit Package';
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
            --secondary: #2c3e50;
            --background: #f8f9fa;
            --sidebar-bg: #2c3e50;
            --sidebar-color: #ecf0f1;
            --text-dark: #333333;
            --text-light: #777777;
            --border-color: #ddd;
            --border-radius: 8px;
            --border-radius-sm: 4px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --spacing-sm: 10px;
            --spacing-md: 20px;
            --spacing-lg: 30px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-color);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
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
            color: var(--sidebar-color);
            text-decoration: none;
            transition: all 0.3s ease;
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
            background-color: white;
            padding: 15px var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-name {
            margin-right: 15px;
            font-weight: 500;
        }

        .logout-btn {
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: color 0.踐3s ease;
        }

        .logout-btn:hover {
            color: #e74c3c;
        }

        .logout-btn i {
            margin-left: 5px;
        }

        .content-section {
            background-color: white;
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: var(--spacing-lg);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .dynamic-field {
            margin-bottom: var(--spacing-sm);
            padding: var(--spacing-sm);
            border: 1px solid #eee;
            border-radius: var(--border-radius);
        }

        .dynamic-field input, .dynamic-field textarea {
            margin-bottom: 5px;
        }

        .btn {
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #d4b01a;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .alert {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-md);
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
    display: block;
    margin-top: var(--spacing-sm);
    border-radius: var(--border-radius-sm);
}

        #gallery-preview img, .existing-gallery img {
            object-fit: cover;
            border: 1px solid var(--border-color);
            max-width: 100px;
            max-height: 100px;
            margin: 5px;
        }

        .existing-gallery, #gallery-preview {
            display: flex;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
            margin-top: var(--spacing-sm);
        }

        .helper-text {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 5px;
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
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul style="margin-bottom: 0;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Edit Package Form -->
        <div class="content-section">
            <h2 class="section-title">Edit Package</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
    <label for="category">Category</label>
    <select name="category" id="category" class="form-control" required>
        <option value="">-- Select Category --</option>
        <option value="International" <?= ($package['category'] == 'International') ? 'selected' : '' ?>>International</option>
        <option value="Domestic" <?= ($package['category'] == 'Domestic') ? 'selected' : '' ?>>Domestic</option>
        <option value="Honeymoon" <?= ($package['category'] == 'Honeymoon') ? 'selected' : '' ?>>Honeymoon</option>
        <option value="Adventure" <?= ($package['category'] == 'Adventure') ? 'selected' : '' ?>>Adventure</option>
        <option value="Luxury" <?= ($package['category'] == 'Luxury') ? 'selected' : '' ?>>Luxury</option>
    </select>
</div>

                <div class="form-group">
                    <label for="name">Package Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($package['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="slug">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($package['slug']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country" class="form-control" value="<?= htmlspecialchars($package['country']) ?>" required>
                </div>
                <div class="form-group">
    <label for="country_image">Country Image</label>
    <?php if (!empty($package['country_image'])): ?>
        <img src="<?= BASE_URL . '/' . htmlspecialchars($package['country_image']) ?>" alt="Current Country Image" class="preview-image package-flag" style="display: block;">
        <div class="helper-text">Current country image. Upload a new image to replace it.</div>
    <?php endif; ?>
    <input type="file" name="country_image" id="country_image" class="form-control" accept="image/*">
    <div class="helper-text">Upload country flag or representative image (recommended size: 100x100px)</div>
    <img id="preview_country" class="preview-image package-flag" src="#" alt="Country image preview">
</div>
                <div class="form-group">
                    <label for="description">Short Description</label>
                    <textarea name="description" id="description" class="form-control" required><?= htmlspecialchars($package['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="full_description">Full Description</label>
                    <textarea name="full_description" id="full_description" class="form-control"><?= htmlspecialchars($package['full_description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control" value="<?= htmlspecialchars($package['price']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="discount_price">Discount Price (Optional)</label>
                    <input type="number" step="0.01" name="discount_price" id="discount_price" class="form-control" value="<?= htmlspecialchars($package['discount_price'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="duration">Duration</label>
                    <input type="text" name="duration" id="duration" class="form-control" value="<?= htmlspecialchars($package['duration']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="included">Included</label>
                    <textarea name="included" id="included" class="form-control"><?= htmlspecialchars($package['included'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="excluded">Excluded</label>
                    <textarea name="excluded" id="excluded" class="form-control"><?= htmlspecialchars($package['excluded'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="featured_image">Featured Image</label>
                    <?php if ($package['featured_image']): ?>
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($package['featured_image']) ?>" alt="Current Featured Image" class="preview-image" style="display: block;">
                        <div class="helper-text">Current featured image. Upload a new image to replace it.</div>
                    <?php endif; ?>
                    <input type="file" name="featured_image" id="featured_image" class="form-control" accept="image/*">
                    <div class="helper-text">Upload JPG, JPEG, PNG, or GIF (recommended size: 800x600px)</div>
                    <img id="preview_featured" class="preview-image" src="#" alt="Featured image preview">
                </div>
             

                <!-- Highlights -->
                <div class="form-group">
                    <label>Highlights</label>
                    <div id="highlights-container">
                        <?php foreach ($highlights as $highlight): ?>
                            <div class="dynamic-field highlight-field">
                                <input type="text" name="highlight_titles[]" class="form-control" value="<?= htmlspecialchars($highlight['title']) ?>" placeholder="Title">
                                <textarea name="highlight_descs[]" class="form-control" placeholder="Description"><?= htmlspecialchars($highlight['desc']) ?></textarea>
                            </div>
                        <?php endforeach; ?>
                        <div class="dynamic-field highlight-field">
                            <input type="text" name="highlight_titles[]" class="form-control" placeholder="Title">
                            <textarea name="highlight_descs[]" class="form-control" placeholder="Description"></textarea>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addHighlightField()">Add Highlight</button>
                </div>

                <!-- Destinations -->
                <div class="form-group">
                    <label>Destinations</label>
                    <div id="destinations-container">
                        <?php foreach ($destinations as $destination): ?>
                            <div class="dynamic-field destination-field">
                                <input type="text" name="destination_names[]" class="form-control" value="<?= htmlspecialchars($destination['name']) ?>" placeholder="Name">
                                <input type="text" name="destination_details[]" class="form-control" value="<?= htmlspecialchars($destination['details']) ?>" placeholder="Details">
                                <input type="text" name="destination_attractions[]" class="form-control" value="<?= htmlspecialchars(implode(', ', $destination['attractions'])) ?>" placeholder="Attractions (comma-separated)">
                            </div>
                        <?php endforeach; ?>
                        <div class="dynamic-field destination-field">
                            <input type="text" name="destination_names[]" class="form-control" placeholder="Name">
                            <input type="text" name="destination_details[]" class="form-control" placeholder="Details">
                            <input type="text" name="destination_attractions[]" class="form-control" placeholder="Attractions (comma-separated)">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addDestinationField()">Add Destination</button>
                </div>

                <!-- Itinerary -->
                <div class="form-group">
                    <label>Itinerary</label>
                    <div id="itinerary-container">
                        <?php foreach ($itinerary as $item): ?>
                            <div class="dynamic-field itinerary-field">
                                <input type="number" name="itinerary_days[]" class="form-control" value="<?= htmlspecialchars($item['day']) ?>" placeholder="Day">
                                <input type="text" name="itinerary_titles[]" class="form-control" value="<?= htmlspecialchars($item['title']) ?>" placeholder="Title">
                                <textarea name="itinerary_descs[]" class="form-control" placeholder="Description"><?= htmlspecialchars($item['desc']) ?></textarea>
                                <input type="text" name="itinerary_activities[]" class="form-control" value="<?= htmlspecialchars(implode(', ', $item['activities'])) ?>" placeholder="Activities (comma-separated)">
                            </div>
                        <?php endforeach; ?>
                        <div class="dynamic-field itinerary-field">
                            <input type="number" name="itinerary_days[]" class="form-control" placeholder="Day">
                            <input type="text" name="itinerary_titles[]" class="form-control" placeholder="Title">
                            <textarea name="itinerary_descs[]" class="form-control" placeholder="Description"></textarea>
                            <input type="text" name="itinerary_activities[]" class="form-control" placeholder="Activities (comma-separated)">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addItineraryField()">Add Itinerary Item</button>
                </div>

                <!-- Gallery -->
                <div class="form-group">
                    <label>Gallery Images</label>
                    <?php if (!empty($gallery)): ?>
                        <div class="existing-gallery">
                            <?php foreach ($gallery as $item): ?>
                                <img src="<?= BASE_URL . '/' . htmlspecialchars($item['path'] ?? $item['src']) ?>" alt="<?= htmlspecialchars($item['alt']) ?>" title="<?= htmlspecialchars($item['alt']) ?>">
                            <?php endforeach; ?>
                        </div>
                        <div class="helper-text">Existing gallery images. Upload new images to add to the gallery.</div>
                    <?php endif; ?>
                    <input type="file" name="gallery_images[]" id="gallery_images" class="form-control" accept="image/*" multiple>
                    <div class="helper-text">Select multiple images to add to the gallery (JPG, JPEG, PNG, GIF; max 5MB each)</div>
                    <div id="gallery-preview"></div>
                </div>

                <!-- Reviews -->
                <div class="form-group">
    <label>Reviews</label>
    <div id="reviews-container">
        <?php foreach ($reviews as $index => $review): ?>
            <div class="dynamic-field review-field">
                <input type="text" name="reviews_names[]" class="form-control" value="<?= htmlspecialchars($review['name']) ?>" placeholder="Name">
                <input type="text" name="reviews_dates[]" class="form-control" value="<?= htmlspecialchars($review['date']) ?>" placeholder="Date (e.g., June 2023)">
                <input type="number" step="0.5" min="1" max="5" name="reviews_ratings[]" class="form-control" value="<?= htmlspecialchars($review['rating']) ?>" placeholder="Rating (1-5)">
                <textarea name="reviews_texts[]" class="form-control" placeholder="Review Text"><?= htmlspecialchars($review['text']) ?></textarea>
                
                <!-- Add image upload field -->
                <div class="form-group mt-2">
                    <label>Reviewer Image</label>
                    <input type="file" name="reviews_images[]" class="form-control">
                    <?php if (!empty($review['image'])): ?>
                        <div class="mt-2">
                            <img src="<?= '../' . $review['image'] ?>" alt="Reviewer" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                            <span class="ml-2">Current image</span>
                        </div>
                    <?php endif; ?>
                </div>
                <hr>
            </div>
        <?php endforeach; ?>
        
        <!-- Template for new reviews -->
        <div class="dynamic-field review-field">
            <input type="text" name="reviews_names[]" class="form-control" placeholder="Name">
            <input type="text" name="reviews_dates[]" class="form-control" placeholder="Date (e.g., June 2023)">
            <input type="number" step="0.5" min="1" max="5" name="reviews_ratings[]" class="form-control" placeholder="Rating (1-5)">
            <textarea name="reviews_texts[]" class="form-control" placeholder="Review Text"></textarea>
            
            <!-- Add image upload field for new reviews -->
            <div class="form-group mt-2">
                <label>Reviewer Image</label>
                <input type="file" name="reviews_images[]" class="form-control">
            </div>
            <hr>
        </div>
    </div>
    <button type="button" class="btn btn-secondary" onclick="addReviewField()">Add Review</button>
</div>
<div class="form-group">
                    <label>
                        <input type="checkbox" name="is_featured" <?= $package['is_featured'] ? 'checked' : '' ?>>
                        Featured Package
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Update Package</button>
                <a href="packages.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview featured image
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
        // Preview country image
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
            const maxFiles = 10; // Maximum number of files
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
                        img.title = file.name;
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            }
        });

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
                <input type="text" name="destination_details[]" class="form-control" placeholder="Details">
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
        
        <!-- Add image upload field -->
        <div class="form-group mt-2">
            <label>Reviewer Image</label>
            <input type="file" name="reviews_images[]" class="form-control">
        </div>
        <hr>
    `;
    container.appendChild(div);
}
    </script>
</body>
</html>