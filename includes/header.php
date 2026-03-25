<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME ?></title>
    <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/images/Dreamscap_Logo.png" type="image/png">
    
    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animate.css">
    
    <!--====== Nice Select CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/nice-select.css">
    
    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/LineIcons.2.0.css">
    
    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.4.5.2.min.css">
    
    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/default.css">
    
    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
</head>
<body>
    <!-- Header Area -->
    <header>
        <div class="header-container container">
            <a href="<?= BASE_URL ?>" class="logo">Dream<span>scape</span></a>
            <nav>
                <ul>
                    <li><a href="<?= BASE_URL ?>">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/packages">Packages</a></li>
                    <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                </ul>
            </nav>
            <button class="cta-button">Book Now</button>
        </div>
    </header>
    <!-- Header Area End -->