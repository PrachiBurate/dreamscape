<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once 'includes/config.php';
require_once 'includes/db.php';

// Get the slug from the URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

try {
    // Fetch the package by slug
    $packageQuery = "SELECT * FROM packages WHERE slug = :slug LIMIT 1";
    $package = $db->select($packageQuery, ['slug' => $slug]);
    
    if (empty($package)) {
        // Handle case where package is not found
        error_log("No package found for slug: " . $slug);
        header('Location: packages.php'); // Redirect to packages page if not found
        exit;
    }
    
    $package = $package[0]; // Get the first (and only) result
    
    // Debug: Log fetched package
    error_log("Package fetched: " . print_r($package, true));
    
    // Decode JSON fields
    $package['highlights'] = isset($package['highlights']) && $package['highlights'] !== null ? json_decode($package['highlights'], true) ?? [] : [];
    $package['destinations'] = isset($package['destinations']) && $package['destinations'] !== null ? json_decode($package['destinations'], true) ?? [] : [];
    $package['itinerary'] = isset($package['itinerary']) && $package['itinerary'] !== null ? json_decode($package['itinerary'], true) ?? [] : [];
    $package['gallery'] = isset($package['gallery']) && $package['gallery'] !== null ? json_decode($package['gallery'], true) ?? [] : [];
    $package['reviews'] = isset($package['reviews']) && $package['reviews'] !== null ? json_decode($package['reviews'], true) ?? [] : [];
    
    // Debug: Log package after JSON decoding
    error_log("Package after JSON decoding: " . print_r($package, true));
} catch (Exception $e) {
    error_log("Error fetching package: " . $e->getMessage());
    header('Location: packages.php'); // Redirect on error
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($package['name']) ?> - Dreamscape</title>
    <link rel="shortcut icon" href="assets/images/Dreamscap_Logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
    <style>
        .navbar-nav .nav-item a {
            font-size: 16px;
            font-weight: 400;
            color: black;
            -webkit-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
            padding: 30px 35px;
            position: relative;
        }
        .sticky {
            position: fixed;
            z-index: 99;
            background-color: #bebebe;
            -webkit-box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.05);
            box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.05);
            -webkit-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
        }
        /* Reuse the same styles from packages.php */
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
            background-color: var(--background);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-md);
        }

        /* Reuse the same header styles */
        header {
            background-color: white;
            box-shadow: var(--box-shadow);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px var(--spacing-md);
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo span {
            color: var(--secondary);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: var(--spacing-md);
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: var(--transition);
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: #eec41e;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background-color: #eec41e;
            transform: translateY(-5px);
        }

        .image-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            padding-top: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.9);
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            object-fit: contain;
            animation: zoom 0.3s;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .modal-close:hover,
        .modal-close:focus {
            color: #bbb;
            text-decoration: none;
        }

        @keyframes zoom {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 90%;
                max-height: 70vh;
            }
        }

        .gallery-item {
            cursor: pointer;
        }

        .section-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 60px;
            color: #2c3e50;
            line-height: 1.2;
            opacity: 1;
            transform: translateY(30px);
            position: relative;
        }

        .section-title span {
            color: #EEC41E;
            position: relative;
            display: inline-block;
            font-weight: 800;
        }

        /* Page Header */
        .page-header {
            position: relative;
            height: 700px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-align: center;
        }

        .page-header-content {
            max-width: 800px;
            margin: 0 auto 40px;
            text-align: center;
            z-index: 2;
        }

        .page-header-content h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .page-header-content p {
            font-size: 18px;
            font-weight: 400;
            line-height: 1.7;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            color: var(--text-dark);
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .breadcrumb-link {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .breadcrumb-link:hover {
            color: #eec41e;
        }

        .breadcrumb-separator {
            color: var(--text-dark);
            font-size: 14px;
        }

        .breadcrumb-current {
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 600;
        }

        /* Package Details Section */
        .package-details-section {
            padding: var(--spacing-xl) 0;
            background-color: var(--background-alt);
            margin-top: 130px; /* Added to create space below the fixed header */
        }

        /* Package Main Layout (Image on Left, Info on Right) */
        .package-main-layout {
            display: flex;
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .package-main-image {
            flex: 1;
            max-width: 50%;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
        }

        .package-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .package-main-info {
            flex: 1;
            background-color: white;
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
        }

        .package-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--spacing-md);
        }

        .package-title h2 {
            font-size: 36px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .package-rating {
            display: flex;
        }

        .package-description {
            font-size: 16px;
            color: var(--text-light);
            margin-bottom: var(--spacing-lg);
            line-height: 1.7;
        }

        /* Package Details Box */
        .package-details-box {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: var(--spacing-sm);
            font-size: 14px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-item strong {
            color: var(--text-dark);
            font-weight: 500;
        }

        .detail-item p {
            color: var(--text-light);
            margin: 0;
            text-align: right;
            max-width: 60%;
        }

        /* Buttons */
        .package-buttons {
            display: flex;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-md);
        }

        .book-now-btn, .trip-enquiry-btn {
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .book-now-btn {
            background-color: #2c3e50;
            color: white;
            border: none;
        }

        .book-now-btn:hover {
            background-color: #3e5062;
        }

        .trip-enquiry-btn {
            background-color: white;
            color: #2c3e50;
            border: 1px solid #2c3e50;
        }

        .trip-enquiry-btn:hover {
            background-color: #f0f0f0;
        }

        /* Trip Code */
        .trip-code {
            font-size: 14px;
            color: var(--text-light);
        }

        .trip-code strong {
            margin-right: 5px;
        }

        /* Adjust Tabs Section */
        .package-tabs-section {
            margin-bottom: var(--spacing-md);
        }

        .package-tabs {
            display: flex;
            flex-wrap: wrap;
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .tab {
            padding: 12px 20px;
            cursor: pointer;
            border: none;
            background-color: transparent;
            transition: var(--transition);
            font-weight: 500;
            outline: none;
        }

        .tab.active {
            background-color: #eec41e;
            color: #2c3e50;
        }

        .package-content {
            background-color: white;
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
        }

        .tab-subtitle {
            font-size: 22px;
            margin-bottom: var(--spacing-md);
            color: var(--text-dark);
        }

        .highlight-list {
            list-style: none;
            margin-bottom: var(--spacing-lg);
        }

        .highlight-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: var(--spacing-sm);
        }

        .highlight-icon {
            color: #eec41e;
            margin-right: var(--spacing-sm);
            font-size: 18px;
        }

        .destinations-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: var(--spacing-md);
        }

        .destination-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .destination-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .destination-header {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-color);
        }

        .destination-name {
            font-size: 18px;
            margin-bottom: var(--spacing-xs);
        }

        .destination-details {
            color: var(--text-light);
            font-size: 14px;
        }

        .destination-attractions {
            padding: var(--spacing-md);
        }

        .attractions-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: var(--spacing-xs);
        }

        .attractions-list {
            list-style: none;
        }

        .attraction-item {
            padding: 5px 0;
            font-size: 14px;
            border-bottom: 1px dashed var(--border-color);
        }

        .attraction-item:last-child {
            border-bottom: none;
        }

        .itinerary-steps {
            list-style: none;
            position: relative;
        }

        .itinerary-steps::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 18px;
            width: 2px;
            background-color: #eec41e;
        }

        .itinerary-step {
            position: relative;
            padding-left: 50px;
            margin-bottom: var(--spacing-lg);
        }

        shovel {
            position: absolute;
            left: 0;
            top: 0;
            width: 36px;
            height: 36px;
            background-color: #eec41e;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            z-index: 1;
        }

        .step-content h4 {
            font-size: 18px;
            margin-bottom: var(--spacing-xs);
        }

        .step-content p {
            color: var(--text-light);
            margin-bottom: var(--spacing-sm);
        }

        .step-activities {
            background-color: var(--background-alt);
            padding: var(--spacing-sm);
            border-radius: var(--border-radius);
            margin-top: var(--spacing-sm);
        }

        .step-activities h5 {
            font-size: 14px;
            margin-bottom: var(--spacing-xs);
        }

        .activities-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .activity-icon {
            color: #2c3e50;
            margin-right: 8px;
            font-size: 14px;
        }

        .destination-galleries {
            margin-top: var(--spacing-lg);
        }

        .destination-gallery {
            margin-bottom: var(--spacing-xl);
        }

        .gallery-location {
            font-size: 20px;
            margin-bottom: var(--spacing-sm);
            color: var(--primary);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: var(--spacing-xs);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: var(--spacing-md);
            margin-top: var(--spacing-md);
        }

        .gallery-item {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            height: 180px;
            transition: var(--transition);
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .reviews-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: var(--spacing-md);
        }

        .review-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: var(--spacing-md);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: var(--spacing-sm);
        }

        .reviewer-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: var(--spacing-sm);
        }

        .reviewer-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .reviewer-info h4 {
            font-size: 16px;
            margin-bottom: 2px;
        }

        .review-date {
            font-size: 12px;
            color: var(--text-light);
        }

        .review-rating {
            display: flex;
            margin-bottom: var(--spacing-xs);
        }

        .star {
            color: var(--accent);
            margin-right: 2px;
        }

        .review-text {
            font-size: 14px;
            color: var(--text-dark);
            font-style: italic;
            line-height: 1.5;
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .destinations-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                padding: 15px;
            }

            nav ul {
                margin-top: 15px;
            }

            nav ul li {
                margin-left: var(--spacing-sm);
            }

            .page-header {
                height: 300px;
            }

            .page-header h1 {
                font-size: 36px;
            }

            .destinations-list {
                grid-template-columns: 1fr;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .reviews-list {
                grid-template-columns: 1fr;
            }

            .package-details-section {
                margin-top: 110px; /* Smaller margin for mobile */
            }

            .package-main-layout {
                flex-direction: column;
            }

            .package-main-image {
                max-width: 100%;
                height: 300px;
            }

            .package-main-info {
                padding: var(--spacing-md);
            }

            .package-title h2 {
                font-size: 28px;
            }

            .package-description {
                font-size: 14px;
            }

            .detail-item {
                flex-direction: column;
                gap: 5px;
            }

            .detail-item p {
                text-align: left;
                max-width: 100%;
            }

            .package-buttons {
                flex-direction: column;
            }

            .book-now-btn, .trip-enquiry-btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .tab {
                padding: 10px 15px;
                font-size: 14px;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: #f8f9fa; 
        }

        .navbar-toggler .toggler-icon {
            width: 30px;
            height: 2px;
            background-color: black;
            display: block;
            margin: 5px 0;
            position: relative;
            -webkit-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
        }
    </style>
</head>
<body>
    <header>
        <div class="header_navbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="/">
                                <img src="assets/images/Dreamscap_Logo.png" alt="Logo">
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" dataර: true data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item">
                                        <a class="page-scroll" href="/">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="/About.html">About</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="page-scroll" href="/packages.php">Packages</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="/blog.php">Blogs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="/contact.php">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="package-details-section">
            <div class="container">
                <div class="package-main-layout">
                    <!-- Left Side: Main Image -->
                    <div class="package-main-image">
                        <img id="overview-image" src="<?= $package['featured_image'] ? htmlspecialchars($package['featured_image']) : BASE_URL . '/assets/images/placeholder.jpg' ?>" alt="Destination Image">
                    </div>

                    <!-- Right Side: Package Info -->
                    <div class="package-main-info">
                        <div class="package-header" data-aos="fade-up">
                            <div class="package-title">
                                <h2 id="package-title"><?= htmlspecialchars($package['name']) ?></h2>
                                <div class="package-rating">
                                    <i class="fas fa-star star"></i>
                                    <i class="fas fa-star star"></i>
                                    <i class="fas fa-star star"></i>
                                    <i class="fas fa-star star"></i>
                                    <i class="fas fa-star star"></i>
                                </div>
                            </div>
                         <p class="package-description">
    <?= htmlspecialchars($package['description'] ?? 'No description available') ?>
</p>

                            <!-- Package Details -->
                       <div class="package-details-box">
    <div class="detail-item">
        <strong>Description</strong>
        <p><?= htmlspecialchars($package['full_description'] ?? 'No description available') ?></p>
    </div>
    <div class="detail-item">
        <strong>Reviews</strong>
        <p><?= count($package['reviews']) ?> Reviews</p>
    </div>
    <div class="detail-item">
        <strong>Trip Duration</strong>
        <p><?= htmlspecialchars($package['duration'] ?? 'N/A') ?></p>
    </div>
</div>
                            <!-- Buttons -->
                            <div class="package-buttons">
                              
                             <button class="trip-enquiry-btn" onclick="window.location.href='/contact.php'"><i class="fas fa-question-circle"></i> Trip Enquiry</button>
                            </div>

                         
                        </div>
                    </div>
                </div>

                <!-- Tabs and Content -->
                <div class="package-tabs-section" data-aos="fade-up">
                    <div class="package-tabs">
                        <button class="tab active">Overview</button>
                        <button class="tab">Destinations</button>
                        <button class="tab">Itinerary</button>
                        <button class="tab">Trip Includes</button>
                        <button class="tab">Trip Excludes</button>
                        <button class="tab">Gallery</button>
                        <button class="tab">Reviews</button>
                      
                    </div>
                </div>

                <div class="package-content" data-aos="fade-up">
                    <div class="tab-content" id="overview-tab">
                        <h3 class="tab-subtitle">Package Highlights</h3>
                        <ul class="highlight-list" id="overview-highlights">
                            <?php foreach ($package['highlights'] as $highlight): ?>
                                <li class="highlight-item">
                                    <i class="fas fa-check-circle highlight-icon"></i>
                                    <div class="highlight-info">
                                        <h4><?= htmlspecialchars($highlight['title'] ?? 'Highlight') ?></h4>
                                        <p><?= htmlspecialchars($highlight['desc'] ?? 'No description') ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                            <?php if (empty($package['highlights'])): ?>
                                <li>No highlights available</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="tab-content" id="destinations-tab" style="display: none;">
                        <h3 class="tab-subtitle">Places You'll Visit</h3>
                        <div class="destinations-list" id="destinations-list">
                            <?php foreach ($package['destinations'] as $destination): ?>
                                <div class="destination-card">
                                    <div class="destination-header">
                                        <h4 class="destination-name"><?= htmlspecialchars($destination['name'] ?? 'Destination') ?></h4>
                                        <div class="destination-details"><?= htmlspecialchars($destination['details'] ?? 'No details') ?></div>
                                    </div>
                                    <div class="destination-attractions">
                                        <div class="attractions-title">What to expect:</div>
                                        <ul class="attractions-list">
                                            <?php if (!empty($destination['attractions'])): ?>
                                                <?php foreach ($destination['attractions'] as $attraction): ?>
                                                    <li class="attraction-item"><?= htmlspecialchars($attraction) ?></li>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <li>No attractions</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <?php if (empty($package['destinations'])): ?>
                                <div>No destinations available</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="tab-content" id="itinerary-tab" style="display: none;">
                        <h3 class="tab-subtitle">Day-by-Day Plan</h3>
                        <ul class="itinerary-steps" id="itinerary-steps">
                            <?php if (is_array($package['itinerary'])): ?>
                                <?php foreach ($package['itinerary'] as $item): ?>
                                    <li class="itinerary-step">
                                        <div class="step-day"><?= htmlspecialchars($item['day'] ?? 'Day') ?></div>
                                        <div class="step-content">
                                            <h4><?= htmlspecialchars($item['title'] ?? 'Day Title') ?></h4>
                                            <p><?= htmlspecialchars($item['desc'] ?? 'No description') ?></p>
                                            <div class="step-activities">
                                                <h5>Activities:</h5>
                                                <ul class="activities-list">
                                                    <?php if (!empty($item['activities'])): ?>
                                                        <?php foreach ($item['activities'] as $activity): ?>
                                                            <li class="activity-item">
                                                                <i class="fas fa-chevron-right activity-icon"></i>
                                                                <span><?= htmlspecialchars($activity) ?></span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <li>No activities</li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?php 
                                $itineraryLines = explode("\n", $package['itinerary'] ?? 'No itinerary available');
                                foreach ($itineraryLines as $index => $line): ?>
                                    <li class="itinerary-step">
                                        <div class="step-day">Day <?= $index + 1 ?></div>
                                        <div class="step-content">
                                            <h4>Day <?= $index + 1 ?></h4>
                                            <p><?= htmlspecialchars($line) ?></p>
                                            <div class="step-activities">
                                                <h5>Activities:</h5>
                                                <ul class="activities-list">
                                                    <li>No activities</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <div class="tab-content" id="trip-includes-tab" style="display: none;">
    <h3 class="tab-subtitle">Trip Includes</h3>
    <?php if (!empty($package['included'])): ?>
        <ul class="highlight-list">
            <?php 
            // Split the included items by new lines and filter out empty lines
            $includedItems = array_filter(array_map('trim', explode("\n", $package['included'])));
            foreach ($includedItems as $item): ?>
                <li class="highlight-item">
                    <i class="fas fa-check-circle highlight-icon"></i>
                    <div class="highlight-info">
                        <p><?= htmlspecialchars($item) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No inclusions specified for this package.</p>
    <?php endif; ?>
</div>

<div class="tab-content" id="trip-excludes-tab" style="display: none;">
    <h3 class="tab-subtitle">Trip Excludes</h3>
    <?php if (!empty($package['excluded'])): ?>
        <ul class="highlight-list">
            <?php 
            // Split the excluded items by new lines and filter out empty lines
            $excludedItems = array_filter(array_map('trim', explode("\n", $package['excluded'])));
            foreach ($excludedItems as $item): ?>
                <li class="highlight-item">
                    <i class="fas fa-times-circle highlight-icon" style="color: #e74c3c;"></i>
                    <div class="highlight-info">
                        <p><?= htmlspecialchars($item) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No exclusions specified for this package.</p>
    <?php endif; ?>
</div>

                    <div class="tab-content" id="gallery-tab" style="display: none;">
                        <h3 class="tab-subtitle">Photo Gallery</h3>
                        <div class="destination-galleries">
                            <div class="destination-gallery">
                                <div class="gallery-grid" id="gallery-grid">
                                    <?php foreach ($package['gallery'] as $item): ?>
                                        <div class="gallery-item">
                                            <img src="<?= BASE_URL . '/' . htmlspecialchars($item['path'] ?? $item['src'] ?? 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($item['alt'] ?? 'Gallery Image') ?>">
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (empty($package['gallery'])): ?>
                                        <div>No gallery images available</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content" id="reviews-tab" style="display: none;">
                        <h3 class="tab-subtitle">Traveler Reviews</h3>
                        <div class="reviews-list" id="reviews-list">
                            <?php if (!empty($package['reviews'])): ?>
                                <?php foreach ($package['reviews'] as $review): ?>
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div class="reviewer-image">
                                                <img src="<?= $review['image'] ?? 'images/reviewers/reviewer' . rand(1, 3) . '.jpg' ?>" alt="<?= htmlspecialchars($review['name'] ?? 'Reviewer') ?>">
                                            </div>
                                            <div class="reviewer-info">
                                                <h4><?= htmlspecialchars($review['name'] ?? 'Reviewer') ?></h4>
                                                <div class="review-date">Traveled: <?= htmlspecialchars($review['date'] ?? 'N/A') ?></div>
                                            </div>
                                        </div>
                                        <div class="review-rating">
                                            <?php
                                            $rating = floatval($review['rating'] ?? 0);
                                            $fullStars = floor($rating);
                                            $halfStar = $rating - $fullStars >= 0.5 ? 1 : 0;
                                            $emptyStars = 5 - $fullStars - $halfStar;
                                            ?>
                                            <?php for ($i = 0; $i < $fullStars; $i++): ?>
                                                <i class="fas fa-star star"></i>
                                            <?php endfor; ?>
                                            <?php if ($halfStar): ?>
                                                <i class="fas fa-star-half-alt star"></i>
                                            <?php endif; ?>
                                            <?php for ($i = 0; $i < $emptyStars; $i++): ?>
                                                <i class="far fa-star star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="review-text">"<?= htmlspecialchars($review['text'] ?? 'No review') ?>"</div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div>No reviews available</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                </div>
            </div>
        </section>

        <div id="footer-placeholder"></div>
    </main>

    <div id="imageModal" class="image-modal">
        <span class="modal-close">×</span>
        <img class="modal-content" id="modalImage" alt="Full-screen image">
    </div>

    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Convert PHP data to JavaScript
        const packageData = <?php echo json_encode($package); ?>;
        console.log('Package Data:', packageData);

        // Back to Top
        window.addEventListener("scroll", function () {
            const backToTop = document.querySelector(".back-to-top");
            if (window.scrollY > 300) {
                backToTop.classList.add("show");
            } else {
                backToTop.classList.remove("show");
            }
        });

        document.querySelector(".back-to-top").addEventListener("click", function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Tabs Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    tabContents.forEach(content => content.style.display = 'none');
                    
                    const tabId = tab.textContent.toLowerCase().replace(/\s+/g, '-') + '-tab';
                    const selectedContent = document.getElementById(tabId);
                    if (selectedContent) {
                        selectedContent.style.display = 'block';
                    }
                });
            });

            // Full-Screen Image Modal Functionality
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const closeBtn = document.querySelector('.modal-close');

            function attachGalleryListeners() {
                const galleryItems = document.querySelectorAll('.gallery-item img');
                galleryItems.forEach(item => {
                    item.addEventListener('click', function() {
                        modal.style.display = 'block';
                        modalImg.src = this.src;
                        modalImg.alt = this.alt;
                    });
                });
            }

            attachGalleryListeners();

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    if (tab.textContent.toLowerCase().trim() === 'gallery') {
                        setTimeout(attachGalleryListeners, 0);
                    }
                });
            });

            closeBtn.addEventListener('click', () => modal.style.display = 'none');
            modal.addEventListener('click', event => {
                if (event.target === modal) modal.style.display = 'none';
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        });

        // Load Footer
        async function loadFooter() {
            try {
                const response = await fetch('footer.html');
                const footerContent = await response.text();
                document.getElementById('footer-placeholder').innerHTML = footerContent;
            } catch (error) {
                console.error('Error loading the footer:', error);
            }
        }

        loadFooter();
    </script>
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.4.5.2.min.js"></script>
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/scrolling-nav.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>