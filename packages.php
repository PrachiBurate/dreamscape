<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once 'includes/config.php';
require_once 'includes/db.php';


$page = 'packages';

$sliders = $db->select(
    "SELECT image_url FROM page_sliders WHERE page_name = :page ORDER BY id ASC",
    ['page' => $page]
);


// Get all packages from the database
try {
    $packagesQuery = "SELECT * FROM packages ORDER BY created_at DESC";
    $packages = $db->select($packagesQuery);
    
    // Debug: Log raw fetched packages
    error_log("Raw packages fetched: " . print_r($packages, true));
    
    // Filter out duplicates by ID
    $uniquePackages = [];
    $seenIds = [];
    foreach ($packages as $package) {
        $packageId = (int) $package['id'];
        if (!in_array($packageId, $seenIds, true)) {
            $seenIds[] = $packageId;
            $uniquePackages[] = $package;
            error_log("Added package ID: {$packageId}, Name: {$package['name']}");
        } else {
            error_log("Duplicate package ID found: {$packageId}, Name: {$package['name']}");
        }
    }
    
    $packages = $uniquePackages;
    
    // Debug: Log unique packages before JSON decoding
    error_log("Unique packages before JSON decoding: " . print_r($packages, true));
    
    // Decode JSON fields for each package
    $packages = array_map(function($package) {
        $package['highlights'] = isset($package['highlights']) && $package['highlights'] !== null ? json_decode($package['highlights'], true) ?? [] : [];
        $package['destinations'] = isset($package['destinations']) && $package['destinations'] !== null ? json_decode($package['destinations'], true) ?? [] : [];
        $package['itinerary'] = isset($package['itinerary']) && $package['itinerary'] !== null ? json_decode($package['itinerary'], true) ?? [] : [];
        $package['gallery'] = isset($package['gallery']) && $package['gallery'] !== null ? json_decode($package['gallery'], true) ?? [] : [];
        $package['reviews'] = isset($package['reviews']) && $package['reviews'] !== null ? json_decode($package['reviews'], true) ?? [] : [];
        return $package;
    }, $packages);
    
    // Debug: Log packages after JSON decoding
    error_log("Packages after JSON decoding: " . print_r($packages, true));
    
    // Debug: Print package details
    echo "<!-- Debug: Packages fetched -->\n";
    foreach ($packages as $package) {
        echo "<!-- ID: {$package['id']}, Name: {$package['name']}, Featured: {$package['is_featured']}, Image: {$package['featured_image']}, Slug: {$package['slug']} -->\n";
    }
} catch (Exception $e) {
    error_log("Error fetching packages: " . $e->getMessage());
    $packages = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dreamscape</title>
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

        .package-image-gallery img,
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .package-image-gallery img[src=""],
        .gallery-item img[src=""] {
            background: #f0f0f0;
            display: none;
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
            max-height: 110vh;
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

        #team-title::after {
            content: "";
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: #eec41e;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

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

.slider-container {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
}

.slider-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
}

.slider-image.active {
  opacity: 1;
}

      /* .page-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(
          135deg,
          rgba(44, 62, 80, 0.8) 0%,
          rgba(52, 73, 94, 0.8) 100%
        );
        z-index: 1;
      } */

      /* About Intro Section */
      .about-intro {
        padding: 80px 0;
        position: relative;
        background-color: var(--white);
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

        .cta-button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .cta-button:hover {
            background-color: #e06700;
            transform: translateY(-2px);
        }

        .packages-intro {
            padding: var(--spacing-xl) 0;
            background-color: var(--background);
        }

        .packages-intro-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto var(--spacing-xl);
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: var(--spacing-lg);
            margin-top: var(--spacing-xl);
        }

        .package-card {
            background-color: white;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            perspective: 1000px;
        }

        .package-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .package-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .package-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .package-card:hover .package-image img {
            transform: scale(1.1);
        }

       .package-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.1) 0%,
        rgba(0,0,0,0.7) 100%
    );
    display: flex;
    align-items: flex-end;
    padding: 15px;
}

        .package-country {
            display: flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 5px 10px;
            border-radius: var(--border-radius-sm);
        }

        .package-country img {
            width: 20px;
            height: auto;
            margin-right: 8px;
        }

        .package-info {
            padding: var(--spacing-md);
        }

        .package-name {
            font-size: 20px;
            margin-bottom: var(--spacing-xs);
            color: var(--text-dark);
        }

        .package-desc {
            color: black;
            font-size: 14px;
            margin-bottom: var(--spacing-md);
        }

        .package-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-sm);
        }

        .package-price {
            font-weight: 700;
            color: #eec41e;
            font-size: 18px;
        }

        .package-duration {
            color:black;
            font-size: 14px;
        }

        .package-button {
            background-color: transparent;
            color: #eec41e;
            border: 1px solid #eec41e;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: block;
            width: 100%;
            text-align: center;
        }

        .package-button:hover {
            background-color: #2c3e50;
            color: white;
        }

        .package-details-section {
            padding: var(--spacing-xl) 0;
            background-color: var(--background-alt);
        }

        .package-header {
            margin-bottom: var(--spacing-lg);
        }

        .package-title {
            display: flex;
            align-items: center;
            margin-bottom: var(--spacing-md);
        }

        .package-flag {
            width: 50px;
            height: 50px;
            margin-right: var(--spacing-sm);
            border-radius: var(--border-radius-sm);
            overflow: hidden;
        }

        .package-flag img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .package-tabs {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: var(--spacing-md);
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

        .package-image-gallery {
            height: 300px;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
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

        .step-day {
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

        @media (max-width: 992px) {
            .packages-grid {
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

            .packages-grid {
                grid-template-columns: 1fr;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .reviews-list {
                grid-template-columns: 1fr;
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
    </style>
    <style>
        /* Search Bar Styling */
.package-search-wrapper {
    position: relative;
    max-width: 500px;
    margin: 0 auto 40px;
}

.package-search-input {
    width: 100%;
    padding: 15px 50px 15px 20px;
    border-radius: 50px;
    border: 1px solid #e0e0e0;
    font-size: 15px;
    outline: none;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.package-search-input:focus {
    border-color: #eec41e;
    box-shadow: 0 8px 20px rgba(238,196,30,0.2);
}

.search-icon {
    position: absolute;
    right: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #eec41e;
    font-size: 18px;
}

.package-category-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #eec41e;
    color: #000;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    text-transform: uppercase;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

    </style>
</head>
<body>
    <main>
     <section class="page-header">
    <?php include 'navbar.html'; ?>

    <div class="slider-container">
        <?php if(!empty($sliders)): ?>
            <?php foreach ($sliders as $index => $slide): ?>
                <div class="slider-image <?= $index === 0 ? 'active' : '' ?>"
                     style="background-image: url('<?= BASE_URL.'/'.$slide['image_url'] ?>');">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback image if no slider found -->
            <div class="slider-image active"
                 style="background-image: url('assets/images/default-banner.jpg');">
            </div>
        <?php endif; ?>
    </div>
</section>

        <section class="packages-intro">
    <div class="container">
    <!-- <div class="page-header-content"> -->
                <!-- <h1 style="color: black;">Our Travel Packages</h1>
                <p style="color: black;">
                    Explore our curated collection of travel packages designed to offer unforgettable experiences.
                </p>
                <div class="breadcrumb-nav">
                    <a href="index.php" class="breadcrumb-link">Home</a>
                    <span class="breadcrumb-separator">></span>
                    <span class="breadcrumb-current">Packages</span>
                </div> -->
            <!-- </div> -->
        <div class="packages-intro-content">
            
            
            <h2 class="section-title" data-aos="fade-up">Discover Our <span>Travel Packages</span></h2>
            <p data-aos="fade-up" data-aos-delay="100">Explore our curated collection of travel packages designed to offer unforgettable experiences. Whether you're seeking adventure, relaxation, or cultural immersion, we have the perfect package for you.</p>
        </div>
        <div class="package-search-wrapper" data-aos="fade-up" data-aos-delay="150">
    <input 
        type="text" 
        id="packageSearch" 
        placeholder="Search packages by destination, name or country..." 
        class="package-search-input"
    >
    <i class="fas fa-search search-icon"></i>
</div>

      <div class="packages-grid">
    <?php if (empty($packages)): ?>
        <div class="col-12 text-center">
            <p>No packages available.</p>
        </div>
    <?php else: ?>
        <?php foreach ($packages as $package): ?>
            <div class="package-card" data-id="<?= htmlspecialchars($package['id']) ?>" data-destination="<?= htmlspecialchars(strtolower($package['slug'])) ?>">
                <div class="package-image">
                    <?php if (!empty($package['featured_image'])): ?>
                        <img src="<?= htmlspecialchars($package['featured_image']) ?>" alt="<?= htmlspecialchars($package['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/placeholder.jpg'">
                    <?php else: ?>
                        <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" alt="No image available">
                    <?php endif; ?>
                    
                     <?php if (!empty($package['category'])): ?>
        <div class="package-category-badge">
            <?= htmlspecialchars($package['category']) ?>
        </div>
    <?php endif; ?>
                    <div class="package-overlay">
                        <div class="package-country">
                            <?php if (!empty($package['country_image'])): ?>
                                <img src="<?= BASE_URL . '/' . htmlspecialchars($package['country_image']) ?>" alt="<?= htmlspecialchars($package['country']) ?> Flag">
                            <?php else: ?>
                                <i class="fas fa-map-marker-alt"></i>
                            <?php endif; ?>
                            <span><?= htmlspecialchars($package['country']) ?></span>
                        </div>
                    </div>
                </div>
                <div class="package-info">
                   
                    <h3 class="package-name"><?= htmlspecialchars($package['name']) ?></h3>
                    <p class="package-desc"><?= htmlspecialchars(substr($package['description'] ?? '', 0, 100)) ?>...</p>
                  <div class="package-details">
    
    <!-- CLICKABLE PRICE -->
    <div 
        class="package-price enquire-price"
        data-id="<?= $package['id'] ?>"
        data-name="<?= htmlspecialchars($package['name']) ?>"
        data-price="<?= number_format($package['price'], 2) ?>"
        style="cursor:pointer;"
        title="Click to Enquire"
    >
        ₹ XXXX
    </div>

    <div class="package-duration">
        <i class="far fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
    </div>

</div>


<button class="package-button" onclick="window.location.href='package-details.php?slug=<?= htmlspecialchars(strtolower($package['slug'])) ?>'">View Details</button>                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
    </div>
</section>

       
            <div id="footer-placeholder"></div>

    </main>

    <div id="imageModal" class="image-modal">
        <span class="modal-close">×</span>
        <img class="modal-content" id="modalImage" alt="Full-screen image">
    </div>
<!-- Package Enquiry Modal -->
<!--<div class="modal fade" id="packageEnquiryModal" tabindex="-1">-->
<!--  <div class="modal-dialog modal-lg modal-dialog-centered">-->
<!--    <div class="modal-content">-->

<!--      <div class="modal-header">-->
<!--        <h5 class="modal-title">Package Enquiry</h5>-->
<!--        <button type="button" class="close" data-dismiss="modal">&times;</button>-->
<!--      </div>-->

<!--      <div class="modal-body">-->

<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</div>-->

    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
    
    
    <div class="modal fade" id="priceEnquiryModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Package Enquiry</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


       <form id="price-enquiry-form">
   <p class="form-message pt-30"></p>
    <!-- ONLY EXTRA FIELD -->
    <input type="hidden" name="package_id" id="modal_pkg_id">

    <div class="row">
        <div class="col-lg-6">
            <div class="single_form">
                <input type="text" name="name" placeholder="Name">
            </div>
        </div>

        <div class="col-lg-6">
            <div class="single_form">
                <input type="text" name="phone" placeholder="Phone">
            </div>
        </div>

        <div class="col-lg-12">
            <div class="single_form">
                <input type="email" name="email" placeholder="Email">
            </div>
        </div>

        <div class="col-lg-12">
            <div class="single_form">
                <textarea name="message" placeholder="Message"></textarea>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="single_form">
                <button type="submit" class="main-btn w-100">
                    Send Message
                </button>
            </div>
        </div>
    </div>

 
</form>

      </div>
    </div>
  </div>
</div>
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
    <script>
  // Using async/await to fetch the footer and inject it into the placeholder
  async function loadFooter() {
    try {
      const response = await fetch('footer.html');
      const footerContent = await response.text();
      document.getElementById('footer-placeholder').innerHTML = footerContent;
    } catch (error) {
      console.error('Error loading the footer:', error);
    }
  }

  // Call the function to load the footer
  loadFooter();
</script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Convert PHP data to JavaScript
        const packagesData = <?php echo json_encode($packages); ?>;
        console.log('Packages Data:', packagesData);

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

        // Tabs and Content Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            const packageFlag = document.querySelector('#package-flag');
            const packageTitle = document.querySelector('#package-title');
            function updateTabContent(data, tabId) {
    const contentElement = document.getElementById(tabId);
    contentElement.innerHTML = ''; // Clear existing content

    if (tabId === 'overview-tab') {
        contentElement.innerHTML = `
            <h3 class="tab-subtitle">Package Highlights</h3>
            <ul class="highlight-list">
                ${data.highlights.map(item => `
                    <li class="highlight-item">
                        <i class="fas fa-check-circle highlight-icon"></i>
                        <div class="highlight-info">
                            <h4>${item.title || 'Highlight'}</h4>
                            <p>${item.desc || 'No description'}</p>
                        </div>
                    </li>
                `).join('') || '<li>No highlights available</li>'}
            </ul>
            <div class="package-image-gallery">
                <img id="overview-image" src="${data.featured_image || 'assets/images/placeholder.jpg'}" alt="Destination Image">
            </div>
        `;
    } else if (tabId === 'destinations-tab') {
        contentElement.innerHTML = `
            <h3 class="tab-subtitle">Places You'll Visit</h3>
            <div class="destinations-list">
                ${data.destinations.map(item => `
                    <div class="destination-card">
                        <div class="destination-header">
                            <h4 class="destination-name">${item.name || 'Destination'}</h4>
                            <div class="destination-details">${item.details || 'No details'}</div>
                        </div>
                        <div class="destination-attractions">
                            <div class="attractions-title">What to expect:</div>
                            <ul class="attractions-list">
                                ${item.attractions ? item.attractions.map(attr => `<li class="attraction-item">${attr}</li>`).join('') : '<li>No attractions</li>'}
                            </ul>
                        </div>
                    </div>
                `).join('') || '<div>No destinations available</div>'}
            </div>
        `;
    } else if (tabId === 'itinerary-tab') {
        // Handle both JSON and text-based itinerary
        let itineraryData;
        if (Array.isArray(data.itinerary)) {
            itineraryData = data.itinerary;
        } else {
            // Convert text-based itinerary to array
            itineraryData = (data.itinerary || 'No itinerary available').split('\n').map((line, index) => ({
                day: `Day ${index + 1}`,
                title: `Day ${index + 1}`,
                desc: line,
                activities: []
            }));
        }
        contentElement.innerHTML = `
            <h3 class="tab-subtitle">Day-by-Day Plan</h3>
            <ul class="itinerary-steps">
                ${itineraryData.map(item => `
                    <li class="itinerary-step">
                        <div class="step-day">${item.day || 'Day'}</div>
                        <div class="step-content">
                            <h4>${item.title || 'Day Title'}</h4>
                            <p>${item.desc || 'No description'}</p>
                            <div class="step-activities">
                                <h5>Activities:</h5>
                                <ul class="activities-list">
                                    ${item.activities && item.activities.length > 0 ? item.activities.map(act => `
                                        <li class="activity-item">
                                            <i class="fas fa-chevron-right activity-icon"></i>
                                            <span>${act}</span>
                                        </li>
                                    `).join('') : '<li>No activities</li>'}
                                </ul>
                            </div>
                        </div>
                    </li>
                `).join('')}
            </ul>
        `;
    } else if (tabId === 'gallery-tab') {
    contentElement.innerHTML = `
        <h3 class="tab-subtitle">Photo Gallery</h3>
        <div class="destination-galleries">
            <div class="destination-gallery">
                <h4 class="gallery-location">${data.name.split(' ')[0]}</h4>
                <div class="gallery-grid">
                    ${data.gallery.map(item => `
                        <div class="gallery-item">
                            <img src="<?= BASE_URL ?>/${item.path || item.src || 'assets/images/placeholder.jpg'}" alt="${item.alt || 'Gallery Image'}">
                        </div>
                    `).join('') || '<div>No gallery images available</div>'}
                </div>
            </div>
        </div>
    `;
} else if (tabId === 'reviews-tab') {
    contentElement.innerHTML = `
        <h3 class="tab-subtitle">Traveler Reviews</h3>
        <div class="reviews-list">
            ${data.reviews.length > 0 ? data.reviews.map(item => `
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-image">
                            ${item.image ? 
                              `<img src="${item.image}" alt="${item.name || 'Reviewer'}">` :
                              `<img src="images/reviewers/reviewer${Math.floor(Math.random() * 3) + 1}.jpg" alt="${item.name || 'Reviewer'}">`
                            }
                        </div>
                        <div class="reviewer-info">
                            <h4>${item.name || 'Reviewer'}</h4>
                            <div class="review-date">Traveled: ${item.date || 'N/A'}</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        ${Array(Math.floor(item.rating || 0)).fill('<i class="fas fa-star star"></i>').join('')}
                        ${item.rating % 1 !== 0 ? '<i class="fas fa-star-half-alt star"></i>' : ''}
                        ${Array(5 - Math.ceil(item.rating || 0)).fill('<i class="far fa-star star"></i>').join('')}
                    </div>
                    <div class="review-text">"${item.text || 'No review'}"</div>
                </div>
            `).join('') : '<div>No reviews available</div>'}
        </div>
    `;
    }
}

            // Tab functionality
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    tabContents.forEach(content => content.style.display = 'none');
                    
                    const tabId = tab.textContent.toLowerCase().trim() + '-tab';
                    const selectedContent = document.getElementById(tabId);
                    if (selectedContent) {
                        selectedContent.style.display = 'block';
                        const slug = document.querySelector('.package-details-section').dataset.currentDestination;
                        const data = packagesData.find(pkg => pkg.slug === slug);
                        if (data) updateTabContent(data, tabId);
                    }
                });
            });

              // Handle View Details buttons
//         const packageCards = document.querySelectorAll('.package-card');
// packageCards.forEach(card => {
//     card.addEventListener('click', function(event) {
//         // Prevent the click from triggering if the "View Details" button is clicked
//         if (event.target.closest('.package-button')) {
//             return; // Let the button handle its own click event
//         }
//         const slug = this.getAttribute('data-destination');
//         window.location.href = 'package-details.php?slug=' + encodeURIComponent(slug);
//     });
// });
// Initialize with the first package but don't scroll to it
const firstPackageButton = document.querySelector('.package-button');
if (firstPackageButton) {
    const packageCard = firstPackageButton.closest('.package-card');
    const slug = packageCard.getAttribute('data-destination');
    const data = packagesData.find(pkg => pkg.slug === slug);
    
    if (data) {
        // Update flag and title
        document.querySelector('#package-flag').src = data.country_image ? '<?= BASE_URL ?>/' + data.country_image : 'default_flag.png';
        document.querySelector('#package-title').textContent = data.name;
        
        // Store current destination
        document.querySelector('.package-details-section').dataset.currentDestination = slug;
        
        // Load overview tab content without scrolling
        updateTabContent(data, 'overview-tab');
    }
}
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
    </script>
    <!-- bannner image slider -->
    <script>
      // Image Slider for Page Header
function startImageSlider() {
  const images = document.querySelectorAll(".slider-image");
  let currentIndex = 0;

  function showNextImage() {
    images[currentIndex].classList.remove("active");
    currentIndex = (currentIndex + 1) % images.length;
    images[currentIndex].classList.add("active");
  }

  // Initial image
  images[currentIndex].classList.add("active");

  // Change image every 1.5 seconds
  setInterval(showNextImage, 1500);
}

// Start the slider when the DOM is loaded
startImageSlider();
    </script>
<script>
// document.getElementById("packageSearch").addEventListener("keyup", function() {
//     const searchValue = this.value.toLowerCase();
//     const packages = document.querySelectorAll(".package-card");

//     packages.forEach(pkg => {
//         const name = pkg.querySelector(".package-name").innerText.toLowerCase();
//         const desc = pkg.querySelector(".package-desc").innerText.toLowerCase();
//         const country = pkg.querySelector(".package-country span")?.innerText.toLowerCase() || "";

//         if (name.includes(searchValue) || desc.includes(searchValue) || country.includes(searchValue)) {
//             pkg.style.display = "block";
//         } else {
//             pkg.style.display = "none";
//         }
//     });
// });
</script>
<script>
$(document).ready(function () {

    $('#price-enquiry-form').submit(function (e) {
        e.preventDefault();

        const form = $(this);

        const name = $('input[name="name"]', form).val().trim();
        const phone = $('input[name="phone"]', form).val().trim();
        const email = $('input[name="email"]', form).val().trim();
        const message = $('textarea[name="message"]', form).val().trim();
        const packageId = $('#modal_pkg_id').val();

        let isValid = true;
        let errorMessage = '';

        // Phone validation (SAME)
        if (!/^[0-9]{10}$/.test(phone)) {
            isValid = false;
            errorMessage += 'Please enter a valid 10-digit phone number.<br>';
        }

        // Email validation (SAME)
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            isValid = false;
            errorMessage += 'Please enter a valid email address.<br>';
        }

        if (name === '') {
            isValid = false;
            errorMessage += 'Name is required.<br>';
        }

        if (message === '') {
            isValid = false;
            errorMessage += 'Message cannot be empty.<br>';
        }

        if (!packageId) {
            isValid = false;
            errorMessage += 'Invalid package selected.<br>';
        }

        if (!isValid) {
            $('.form-message', form).html(
                '<div class="alert alert-danger">' + errorMessage + '</div>'
            );
            return;
        }

        // AJAX (SAME FLOW)
        $.ajax({
            url: 'submit_package_enquiry.php',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function (response) {
                $('.form-message', form).html(
                    response.success
                        ? '<div class="alert alert-success">' + response.message + '</div>'
                        : '<div class="alert alert-danger">' + response.message + '</div>'
                );

                if (response.success) {
                    form[0].reset();
                }
            },
            error: function () {
                $('.form-message', form).html(
                    '<div class="alert alert-danger">An error occurred. Please try again.</div>'
                );
            }
        });
    });

});
</script>

<script>
$(document).on('click', '.enquire-price', function () {

    const packageId = $(this).data('id');

    // Set package ID
    $('#modal_pkg_id').val(packageId);

    // Open modal
    $('#priceEnquiryModal').modal('show');

});
</script>


    <!-- banner image slider end -->
 
</body>
</html>