<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Fetch hero section data
// try {
//     $hero_data = $db->select("SELECT * FROM hero_section LIMIT 1")[0] ?? [
//         'image_url' => 'assets/images/hero-area.jpg',
//         'title' => 'Explore the world with <span>exciting people</span>',
//         'description' => 'Lorem ipsum dolor amet, consetetur sadipscing elitr sed diam nonumy eirmod tempor invidun dolore.'
//     ];
// } catch (Exception $e) {
//     error_log("Error fetching hero section data: " . $e->getMessage());
//     $hero_data = [
//         'image_url' => 'assets/images/hero-area.jpg',
//         'title' => 'Explore the world with <span>exciting people</span>',
//         'description' => 'Lorem ipsum dolor amet, consetetur sadipscing elitr sed diam nonumy eirmod tempor invidun dolore.'
//     ];
// }
try {
    $hero_data = $db->select("SELECT * FROM hero_section ORDER BY id DESC");

    if(empty($hero_data)) {
        $hero_data = [
            [
                'image_url' => 'assets/images/hero-area.jpg',
                'title' => 'Explore the world with <span>exciting people</span>',
                'description' => 'Lorem ipsum dolor amet, consetetur sadipscing elitr sed diam nonumy eirmod tempor invidun dolore.'
            ]
        ];
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    $hero_data = [
        [
            'image_url' => 'assets/images/hero-area.jpg',
            'title' => 'Explore the world with <span>exciting people</span>',
            'description' => 'Lorem ipsum dolor amet, consetetur sadipscing elitr sed diam nonumy eirmod tempor invidun dolore.'
        ]
    ];
}

// Fetch featured packages from the packages table
try {
    $packagesQuery = "SELECT * FROM packages WHERE is_featured = 1 ORDER BY created_at DESC";
    $packages = $db->select($packagesQuery);
    
    // Filter out duplicates by ID
    $uniquePackages = [];
    $seenIds = [];
    foreach ($packages as $package) {
        $packageId = (int) $package['id'];
        if (!in_array($packageId, $seenIds, true)) {
            $seenIds[] = $packageId;
            $uniquePackages[] = $package;
        }
    }
    
    $packages = $uniquePackages;
    
    // Decode JSON fields and map to homepage structure
    $packages = array_map(function($package) {
        $package['highlights'] = isset($package['highlights']) && $package['highlights'] !== null ? json_decode($package['highlights'], true) ?? [] : [];
        $package['destinations'] = isset($package['destinations']) && $package['destinations'] !== null ? json_decode($package['destinations'], true) ?? [] : [];
        $package['itinerary'] = isset($package['itinerary']) && $package['itinerary'] !== null ? json_decode($package['itinerary'], true) ?? [] : [];
        $package['gallery'] = isset($package['gallery']) && $package['gallery'] !== null ? json_decode($package['gallery'], true) ?? [] : [];
        $package['reviews'] = isset($package['reviews']) && $package['reviews'] !== null ? json_decode($package['reviews'], true) ?? [] : [];
        $package['title'] = $package['name'];
        $package['image'] = $package['featured_image'];
        $package['description'] = substr($package['description'] ?? '', 0, 100) . '...';
        $durationParts = explode(' ', $package['duration'] ?? '7 Days 6 Nights');
        $package['days'] = $durationParts[0] ?? '7';
        $package['nights'] = $durationParts[2] ?? '6';
        $package['reviews_count'] = count($package['reviews'] ?? []);
        $package['price_text'] = 'Per Person';
        return $package;
    }, $packages);
    
    // Debug: Log packages
    error_log("Packages fetched for homepage: " . print_r($packages, true));
} catch (Exception $e) {
    error_log("Error fetching featured packages: " . $e->getMessage());
    $packages = [];
}
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <style>
        html, body {
            overflow-x: hidden;
        }
        /* Navigation Buttons */
        .slider-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #2c3e4f;
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index:1;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .slider-nav-btn:hover {
            background: #eec41e;
        }

        .slider-nav-prev {
            left: 10px;
        }

        .slider-nav-next {
            right: 10px;
        }

        /* Services Slider Container */
        .services-slider-container {
            position: relative;
            padding: 0 50px;
            margin: 0 -15px;
            overflow: hidden;
        }

        /* Services Slider */
        .services-slider-container {
            position: relative;
            padding: 0 50px;
            margin: 0;
            overflow: hidden;
            width: 100%;
            max-width: 100%;
        }

        .services-slider {
            display: flex;
            overflow-y: hidden;
            overflow-x: hidden;
            scroll-behavior: smooth;
            padding: 0;
            width: 100%;
            max-width: 100%;
        }

        .services-slider .col-lg-3 {
            flex: 0 0 auto;
            width: 250px;
            min-width: 250px;
            padding: 0 15px;
            flex-shrink: 0;
        }

        @media (min-width: 1200px) {
            .services_area .container {
                max-width: 100vw;
                padding-left: 0;
                padding-right: 0;
            }
            .services-slider {
                flex-wrap: nowrap;
                justify-content: flex-start;
                width: auto;
            }
            .services-slider .col-lg-3 {
                flex: 0 0 auto;
                width: 250px;
                max-width: none;
            }
            .services-slider-container {
                padding: 0 50px;
                max-width: 100vw;
            }
        }

        @media (max-width: 1199px) {
            .services-slider .col-lg-3 {
                flex: 0 0 33.333%;
                max-width: 33.333%;
            }
        }

        @media (max-width: 991px) {
            .services-slider .col-lg-3 {
                flex: 0 0 50%;
                max-width: 50%;
                min-width: 200px;
            }
        }

        @media (max-width: 767px) {
            .services-slider-container {
                padding: 0 30px;
                overflow: hidden;
            }

            .services-slider {
                width: 100%;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
            }

            .services-slider .col-lg-3 {
                flex: 0 0 100%;
                max-width: 100%;
                min-width: 100%;
                width: 100%;
                padding: 0 5px;
                scroll-snap-align: center;
            }

            .slider-nav-btn {
                width: 30px;
                height: 30px;
                font-size: 16px;
            }

            .slider-nav-prev {
                left: 2px;
            }

            .slider-nav-next {
                right: 2px;
            }
        }

        @media (max-width: 480px) {
            .services-slider-container {
                padding: 0 25px;
            }

            .services-slider .col-lg-3 {
                width: 100%;
                min-width: 100%;
                padding: 0 3px;
            }

            .slider-nav-btn {
                width: 25px;
                height: 25px;
                font-size: 14px;
            }
        }

        #about .about_content {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        #about .about_content.animate-from-right {
            opacity: 1;
            transform: translateX(0);
        }

        #about .section-subtitle {
            transition-delay: 0.2s;
        }

        #about .section-title {
            transition-delay: 0.4s;
        }

        #about p {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            transition-delay: 0.6s;
        }

        #about p.animate-from-right {
            opacity: 1;
            transform: translateX(0);
        }

        #about .about_btn {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            transition-delay: 0.8s;
        }

        #about .about_btn.animate-from-right {
            opacity: 1;
            transform: translateX(0);
        }

        #about .about_image img {
            transition: transform 0.5s ease;
        }

        #about .about_image:hover img {
            transform: scale(1.03);
        }

        .section-subtitle,
        .section-title,
        .g,
        .team_area div[style="display: flex;"] {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .animate-from-right {
            opacity: 1 !important;
            transform: translateX(0) !important;
        }

        .section-subtitle.animate-from-right {
            transition-delay: 0.1s;
        }

        .section-title.animate-from-right {
            transition-delay: 0.3s;
        }

        .g.animate-from-right {
            transition-delay: 0.5s;
        }

        .team_area div[style="display: flex;"].animate-from-right {
            transition-delay: 0.7s;
        }

        .meditation-image {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            margin-top: 24%;
        }

        .meditation-image.animate-from-left {
            opacity: 1;
            transform: translateX(0);
        }

        .meditation-image:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }

        @media (max-width: 767px) {
            .meditation-image {
                transform: translateX(0);
                max-width: 90%;
                margin: 20px auto;
            }

            .meditation-image.animate-from-left {
                transform: translateX(0);
            }

            .meditation-image-container {
                text-align: center;
                margin: 0 auto;
                width: 100%;
                padding: 0 15px;
            }
        }

        @media (max-width: 480px) {
            .meditation-image {
                max-width: 100%;
                margin: 10px auto;
            }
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

        .section-title1 {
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

        .section-title1 span {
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

        .section-subtitle {
            font-size: 16px;
            font-weight: 600;
            color: #EEC41E;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            display: inline-block;
            position: relative;
            padding-left: 40px;
            opacity: 1;
            transform: translateY(20px);
        }

        .section-subtitle::before {
            content: "";
            position: absolute;
            width: 30px;
            height: 2px;
            background-color: #EEC41E;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        #team-ti::after {
            content: "";
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: #eec41e;
            bottom: -10px;
            left: 0%;
        }

        #team-tit::after {
            content: "";
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: #eec41e;
            bottom: -10px;
            left: 0%;
        }

        @media (max-width: 768px) {
            #team-tit::after {
                left: 25%;
                transform: translateX(-50%);
            }

            .section-title1 {
                left: 25%;
            }

            .section-subtitle {
                left: 25%;
            }
        }

        .single_service {
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: transform 0.3s ease;
            position: relative;
        }

        .single_service:hover {
            transform: translateY(-5px) rotateX(5deg) rotateY(5deg);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .single_service::before,
        .single_service::after {
            content: "";
            position: absolute;
            transition: all 0.4s ease-in-out;
        }

        .single_service::before {
            top: 0;
            left: 0;
            width: 2px;
            height: 0;
            background-color: #2c3e4f;
        }

        .single_service::after {
            bottom: 0;
            left: 0;
            height: 2px;
            width: 0;
            background-color: #edc31e;
        }

        .single_service:hover::before {
            height: 100%;
        }

        .single_service:hover::after {
            width: 100%;
        }

        .glare {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0) 60%);
            opacity: 0;
            transition: opacity 0.3s;
            pointer-events: none;
        }

        .single_service:hover .glare {
            opacity: 1;
        }

        .about_image {
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
            transform: translateZ(0);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about_image:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .about_image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 70%, rgba(0,0,0,0.3) 100%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .about_image:hover::after {
            opacity: 1;
        }

        .about_image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 0 solid rgba(255,255,255,0.3);
            transition: all 0.5s ease;
            z-index: 1;
        }

        .about_image:hover::before {
            border-width: 8px;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
        }

        .single_counter {
            position: relative;
            transition: all 0.4s ease;
            transform-style: preserve-3d;
            transform: translateZ(0) perspective(1000px);
            backface-visibility: hidden;
        }

        .single_counter:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .single_counter:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 100%;
            height: 15px;
            opacity: 0;
            background: radial-gradient(ellipse at center, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0) 80%);
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .single_counter:hover:after {
            opacity: 0.6;
        }

        .counter_wrapper {
            transition: transform 0.3s ease;
        }

        .single_counter:hover .counter_wrapper {
            transform: scale(1.05);
        }

        .testimonial-item p {
            max-height: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
        }

        #testimonials {
            padding: 60px 0;
            text-align: center;
            position: relative;
            color: #fff;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
        }

        #testimonials::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        #testimonials .container {
            position: relative;
            z-index: 2;
        }

        #testimonials .section-header {
            margin-bottom: 40px;
        }

        #testimonials .testimonial-item {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        #testimonials .testimonial-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid #eec41e;
            margin-bottom: 15px;
            object-fit: cover;
        }

        #testimonials h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 5px 0;
            color: #eec41e;
        }

        #testimonials h4 {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 15px;
        }

        #testimonials p {
            font-size: 16px;
            font-style: italic;
            color: #eee;
            margin-bottom: 15px;
        }

        .swiper-pagination {
            margin-top: 15px;
            position: relative !important;
            bottom: 0 !important;
        }

        .swiper-pagination-bullet {
            background: #bbb;
            opacity: 0.7;
        }

        .swiper-pagination-bullet-active {
            background: #fdac00;
            opacity: 1;
        }

        .section-title span {
            display: inline-block;
            padding: 0;
            transition: transform 0.3s ease;
        }

        .section-title span:hover {
            transform: translateY(-8px);
        }

        .slider-nav-btn1 {
            position: absolute;
            z-index: 20;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #2c3e4f;
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .slider-nav-btn1:hover {
            background: #eec41e;
        }

        .slider-nav-prev1 {
            left: 10px;
            z-index: 20;
        }

        .slider-nav-next2 {
            right: 10px;
            z-index: 20;
        }

        .packges_area {
            width: 100%;
            position: relative;
            padding-bottom: 200px;
        }

        .packges_area .section_title {
            max-width: 1200px;
            margin: 0 auto;
        }

        .packages-slider-container {
            position: relative;
            overflow-x: hidden;
            width: 100%;
            padding: 0 30px;
            margin-bottom: 70px;
        }

        .packages-slider {
            display: flex;
            gap: 30px;
            overflow-x: hidden;
            scroll-behavior: smooth;
            width: 100%;
        }

        .package-card {
            width: 400px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            flex: 0 0 400px;
            margin-bottom: 20px;
            transition: all 0.4s ease;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .package-card:hover {
            transform: translateY(-15px) rotateX(5deg);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }

        .package-card:hover .package-image::after {
            opacity: 0.3;
        }

        .package-image {
            height: 250px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .package-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.6) 100%);
            opacity: 0.5;
            transition: opacity 0.4s ease;
        }

        .package-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .package-card:hover .package-image img {
            transform: scale(1.1);
        }

        .package-content {
            padding: 25px;
            position: relative;
            z-index: 1;
            background: white;
        }

        .package-title {
            color: #1a3b5d;
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .package-card:hover .package-title {
            color: #EEC41E;
        }

        .package-description {
            color: #666;
            font-size: 17px;
            margin-bottom: 25px;
            line-height: 1.6;
            height: 82px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-box-orient: vertical;
        }

        .package-details {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .package-duration {
            display: flex;
            align-items: center;
            color: #777;
            font-size: 16px;
            margin-right: 20px;
        }

        .package-duration img {
            width: 20px;
            margin-right: 8px;
        }

        .package-rating {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
        }

        .stars {
            display: flex;
        }

        .star {
            color: #EEC41E;
            font-size: 18px;
            margin-right: 4px;
        }

        .reviews {
            color: #777;
            font-size: 15px;
            margin-top: 4px;
        }

        .package-price {
            color: #1a3b5d;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            align-items: center;
        }

        .price-text {
            font-size: 14px;
            color: #777;
            margin-left: 5px;
        }

        .view-all-button-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 20px;
        }

        .view-all-btn {
            display: inline-block;
            background-color: #2c3e50;
            color: white;
            font-size: 18px;
            font-weight: 600;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(26, 59, 93, 0.3);
            transition: all 0.3s ease;
            transform: translateZ(0);
            position: relative;
            overflow: hidden;
        }

        .view-all-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #EEC41E;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.5s ease;
            z-index: -1;
        }

        .view-all-btn:hover {
            background-color: #EEC41E;
            color: #2c3e50;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 152, 0, 0.4);
        }

        .view-all-btn:hover:before {
            transform: scaleX(1);
            transform-origin: left;
        }

        .background-shape {
            position: absolute;
            width: 55%;
            height: 60%;
            border: 1px solid black;
            border-top-right-radius: 250px;
            border-bottom-right-radius: 200px;
            z-index: 0;
            left: -5%;
        }

        .team_area {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pt-120 {
            padding-top: 120px;
        }

        .pb-130 {
            padding-bottom: 130px;
        }

        .a {
            border-radius: 30px;
            width: 90%;
            height: auto;
            max-width: 1600px;
            display: flex;
            align-items: center;
        }

        .b {
            padding: 0 5%;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .c {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 5%;
        }

        .d {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 50%;
        }

        .d svg {
            width: 100%;
            height: auto;
            max-height: 70vh;
        }

        .e {
            flex: 1;
            color: #d8cba7;
            max-width: 45%;
            padding-right: 2%;
        }

        .g {
            line-height: 1.8;
            margin-bottom: 5vh;
            font-size: 1.1vw;
        }

        .see-more {
            background: transparent;
            border: 2px solid #e95d7f;
            color: #d8cba7;
            padding: 1.2vh 3vw;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1vw;
        }

        .see-more:hover {
            background: rgba(233, 93, 127, 0.1);
        }

        @media (min-width: 1921px) {
            .g {
                font-size: 18px;
            }

            .see-more {
                font-size: 16px;
                padding: 15px 40px;
            }
        }

        @media (max-width: 1366px) {
            .a {
                height: 90vh;
            }

            .g {
                font-size: 16px;
                margin-bottom: 4vh;
            }
        }

        @media (max-width: 992px) {
            .background-shape {
                display: none;
            }

            .a {
                height: auto;
                padding: 5vh 0;
            }

            .c {
                flex-direction: column;
                gap: 6vh;
            }

            .d,
            .e {
                max-width: 90%;
            }

            .g {
                font-size: 16px;
                text-align: center;
            }

            .see-more {
                display: block;
                margin: 0 auto;
                padding: 12px 30px;
                font-size: 16px;
            }
        }
    </style>
    <style>
        .counter_wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.counter_number {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

.counter {
    font-size: 36px;
    font-weight: 700;
    color: #38424D;
    line-height: 1;
}

.plus {
    font-size: 34px;
    font-weight: 700;
    color: #38424D;
    line-height: 1;
}

.counter_wrapper p {
    margin-top: 6px;
    font-size: 16px;
    color: #6c757d;
}

    </style>
    <meta charset="utf-8">
    <title>Dreamscape</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="shortcut icon" href="assets/images/Dreamscap_Logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="header_area">
        <!--<div class="header_navbar">-->
        <!--    <div class="container">-->
        <!--        <div class="row">-->
        <!--            <div class="col-lg-12">-->
        <!--                <nav class="navbar navbar-expand-lg">-->
        <!--                    <a class="navbar-brand" href="/">-->
        <!--                        <img src="assets/images/Dreamscap_Logo.png" alt="Logo">-->
        <!--                    </a>-->
        <!--                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">-->
        <!--                        <span class="toggler-icon"></span>-->
        <!--                        <span class="toggler-icon"></span>-->
        <!--                        <span class="toggler-icon"></span>-->
        <!--                    </button>-->
        <!--                    <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">-->
        <!--                        <ul id="nav" class="navbar-nav ml-auto">-->
        <!--                            <li class="nav-item active">-->
        <!--                                <a class="page-scroll" href="#home">Home</a>-->
        <!--                            </li>-->
        <!--                            <li class="nav-item">-->
        <!--                                <a class="page-scroll" href="/About.html#about">About</a>-->
        <!--                            </li>-->
        <!--                            <li class="nav-item">-->
        <!--                                <a class="page-scroll" href="/packages.php#packges">Packages</a>-->
        <!--                            </li>-->
                                 
        <!--                            <li class="nav-item">-->
        <!--                                <a class="page-scroll" href="/blog.php">Blogs</a>-->
        <!--                            </li>-->
        <!--                            <li class="nav-item">-->
        <!--                                <a class="page-scroll" href="/contact.php">Contact</a>-->
        <!--                            </li>-->
        <!--                        </ul>-->
        <!--                    </div>-->
        <!--                </nav>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        
        <?php include 'navbar.html'; ?>
        <!--<div id="home" class="header_slider">-->
        <!--    <div class="single_slider bg_cover d-flex align-items-center" style="background-image: url(<?= BASE_URL . '/' . htmlspecialchars($hero_data['image_url']) ?>)">-->
        <!--        <div class="container">-->
        <!--            <div class="row">-->
        <!--                <div class="col-lg-6 col-md-8">-->
        <!--                    <div class="slider_content">-->
        <!--                        <h2 class="slider_title wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.2s"><?= $hero_data['title'] ?></h2>-->
        <!--                        <p class="wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.5s"><?= htmlspecialchars($hero_data['description']) ?></p>-->
        <!--                        <a href="/contact.php" class="main-btn wow fadeInLeftBig page-scroll" data-wow-duration="1.3s" data-wow-delay="0.8s">Show Trips</a>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        
        <div id="homeSlider" class="carousel slide header_slider" data-ride="carousel">
    <div class="carousel-inner">

        <?php $active = 'active'; foreach($hero_data as $hero): ?>
        <div class="carousel-item <?= $active ?>">
            <div class="single_slider bg_cover d-flex align-items-center" 
                 style="background-image: url(<?= BASE_URL . '/' . $hero['image_url'] ?>)">
                
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-8">
                            <div class="slider_content">
                                <h2 class="slider_title wow fadeInLeftBig" data-wow-duration="1.3s">
                                    <?= $hero['title'] ?>
                                </h2>
                                <p class="wow fadeInLeftBig" data-wow-duration="1.3s">
                                    <?= htmlspecialchars($hero['description']) ?>
                                </p>
                              <a href="<?= htmlspecialchars($hero['button_link']) ?>"
   class="main-btn wow fadeInLeftBig">
   <?= htmlspecialchars($hero['button_text']) ?>
</a>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <?php $active = ''; endforeach; ?>

    </div>

    <!-- Controls -->
    <a class="carousel-control-prev" href="#homeSlider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </a>

    <a class="carousel-control-next" href="#homeSlider" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
    </a>
</div>

    </section>

    <section id="about" class="about_area pt-130 pb-130">
        <div class="about_wrapper">
            <div class="about_image bg_cover" style="background-image: url(assets/images/AboutImg.jpg)"></div>
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-lg-6">
                        <div class="about_content">
                            <div class="section_title">
                                <h3 class="title">About Us <br> Crafting Luxury Journeys <span> Since 2012</span></h3>
                                <p>Driven by wanderlust and a passion for showing the world in its finest light, Dreamscape Holidays began its journey in 2012 with a simple but elegant vision. Over the years, we’ve explored the globe, built cherished friendships, uncovered hidden gems, and created bespoke travel experiences. From the majestic peaks of the Himalayas to the golden warmth of the Thar Desert, from Africa’s wild beauty to the sparkling allure of Dubai — we’ve left no destination unexplored, and no detail overlooked.</p>
                                <br>
                                <a href="/About.php" class="main-btn">Know More</a>
                            </div>
                        </div>
<div class="about_counter d-flex justify-content-between align-items-center">

                          <div class="single_counter counter_1 d-flex justify-content-center align-items-center wow fadeInUpBig"
     data-wow-duration="1.3s" data-wow-delay="0.2s">
    <div class="counter_wrapper">
        <div class="counter_number">
            <span class="counter">5000</span>
            <span class="plus">+</span>
        </div>
        <p>Happy Travellers</p>
    </div>
</div>

<div class="single_counter counter_2 d-flex justify-content-center align-items-center wow fadeInUpBig"
     data-wow-duration="1.3s" data-wow-delay="0.5s">
    <div class="counter_wrapper">
        <div class="counter_number">
            <span class="counter">50</span>
            <span class="plus">+</span>
        </div>
        <p>5 Star Ratings</p>
    </div>
</div>

<div class="single_counter counter_3 d-flex justify-content-center align-items-center wow fadeInUpBig"
     data-wow-duration="1.3s" data-wow-delay="0.8s">
    <div class="counter_wrapper">
        <div class="counter_number">
            <span class="counter">50</span>
            <span class="plus">+</span>
        </div>
        <p>Itineraries</p>
    </div>
</div>

                            <!--<div class="single_counter counter_1 d-flex justify-content-center align-items-center wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="1.1s">-->
                            <!--    <div class="counter_wrapper">-->
                            <!--        <span class="counter">15</span>-->
                            <!--        <p>Team Members</p>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="packges">
        <div class="section_title text-center pb-50">
            <h2 class="section-title" id="team-title">
                Our Holiday <span>Packages</span>
            </h2>
        </div>
        <div class="packages-slider-container">
            <button class="slider-nav-btn1 slider-nav-prev1"><</button>
            <button class="slider-nav-btn1 slider-nav-next2">></button>
            <div class="packages-slider">
                <?php if (empty($packages)): ?>
                    <div class="col-lg-12 text-center">
                        <p>No featured packages available.</p>
                    </div>
                <?php else: ?>
                    <?php
                    // Set the number of packages to display based on screen width
                    $displayCount = ceil((isset($_SERVER['HTTP_X_WINDOW_WIDTH']) ? $_SERVER['HTTP_X_WINDOW_WIDTH'] : 1200) / 430) * 3;
                    $totalPackages = count($packages);
                    $displayCount = min($displayCount, $totalPackages);

                    for ($i = 0; $i < $displayCount; $i++):
                        $package = $packages[$i];
                    ?>
                        <div class="package-card" data-id="<?= htmlspecialchars($package['id']) ?>" onclick="window.location.href='/package-details.php?slug=<?= htmlspecialchars($package['slug']) ?>'">
                            <div class="package-image">
                                <img src="<?= BASE_URL . '/' . htmlspecialchars($package['image']) ?>" alt="<?= htmlspecialchars($package['title']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/default-package.jpg'">
                            </div>
                            <div class="package-content">
                                <h3 class="package-title"><?= htmlspecialchars($package['title']) ?></h3>
                                <p class="package-description"><?= htmlspecialchars($package['description']) ?></p>
                                <div class="package-details">
                                    <div class="package-duration">
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%23777' d='M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z'/%3E%3C/svg%3E" alt="Clock">
                                        <span><?= htmlspecialchars($package['days']) ?> Days </span>
                                    </div>
                                </div>
                                <div class="package-rating">
                                    <div>
                                        <div class="stars">
                                            <div class="star">★</div>
                                            <div class="star">★</div>
                                            <div class="star">★</div>
                                            <div class="star">★</div>
                                            <div class="star">★</div>
                                        </div>
                                        <div class="reviews">(<?= htmlspecialchars($package['reviews_count']) ?> Reviews)</div>
                                    </div>
                                    <div class="package-price">
                                        From ₹<?= number_format($package['price'], 2) ?> <span class="price-text">/ <?= htmlspecialchars($package['price_text']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="view-all-button-container">
            <a href="/packages.php" class="view-all-btn">View All Destinations</a>
        </div>
    </section>

    <section id="services" class="services_area pt-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section_title text-center pb-25">
                        <h2 class="section-title" id="team-title">
                            <span>Services</span> We Provide
                        </h2>
                        <p>Crafting seamless journeys with luxury, comfort, and care. </p>
                    </div>
                </div>
            </div>
            <div class="services-slider-container">
                <button class="slider-nav-btn slider-nav-prev"><</button>
                <div class="services-slider">
                    <?php
                    try {
                        $services = $db->select("SELECT id, title, description, icon FROM services WHERE status = :status ORDER BY order_number ASC", ['status' => 1]);
                        if (!empty($services) && is_array($services)) {
                            $delay = 0.2;
                            foreach ($services as $service) {
                    ?>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="single_service mt-30 text-center wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="<?php echo $delay; ?>s">
                                        <div class="glare"></div>
                                        <div class="services_icon">
                                            <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                                        </div>
                                        <div class="services_content">
                                            <h4 class="title"><?php echo htmlspecialchars($service['title']); ?></h4>
                                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                                        </div>
                                    </div>
                                </div>
                    <?php
                                $delay += 0.2;
                            }
                        } else {
                    ?>
                            <div class="col-lg-12 text-center">
                                <p>No active services available at the moment.</p>
                            </div>
                    <?php
                        }
                    } catch (Exception $e) {
                        error_log("Service query error: " . $e->getMessage());
                    ?>
                        <div class="col-lg-12 text-center">
                            <p>Error loading services: <?php echo htmlspecialchars($e->getMessage()); ?></p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <button class="slider-nav-btn slider-nav-next">></button>
            </div>
        </div>
    </section>

    <section id="gallery" class="gallery_area">
    </section>

    <section id="team" class="team_area pt-120 pb-130">
        <div class="a">
            <div class="b">
                <div class="c">
                    <div class="d">
                        <div class="background-shape"></div>
                        <img src="assets/images/a_At_Dreamscape_Holida.png" alt="Person meditating" class="meditation-image">
                    </div>
                    <div class="e">
                        <span class="section-subtitle" id="intro-subtitle">How We Work</span>
                        <h2 class="section-title1" id="team-tit">
                           Our <span>Process</span>
                        </h2>
                        <p class="g">At Dreamscape Holidays, we believe every journey should be smooth, personalized, and memorable. Our process begins with understanding your travel dreams, preferences, and budget. From crafting customized itineraries to handling bookings, accommodations, and on-ground support, we take care of every detail so you can travel stress-free.
</p>
                        <div style="display: flex;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#2c3e50" class="bi bi-airplane-fill" viewBox="0 0 16 16">
                                <path d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849"/>
                            </svg>
                            <p style="margin-left: 2%;">From planning to takeoff and beyond, we ensure a seamless travel experience at every step.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    try {
        $testimonials = $db->select("SELECT * FROM testimonials ORDER BY created_at DESC");
    } catch (Exception $e) {
        error_log("Error fetching testimonials: " . $e->getMessage());
        $testimonials = [];
    }
    ?>

    <section id="testimonials">
        <div class="container">
            <header class="section-header">
                <h2 class="section-title" id="testimonials-title">
                    Testimonials & reviews
                </h2>
            </header>
            <div class="swiper testimonial-swiper" role="region" aria-label="Testimonials Slider">
                <div class="swiper-wrapper">
                    <?php if (empty($testimonials)): ?>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p style="color: black;">No testimonials available.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="<?= !empty($testimonial['image']) ? BASE_URL . '/Uploads/' . htmlspecialchars($testimonial['image']) : BASE_URL . '/assets/images/default-testimonial.jpg' ?>" class="testimonial-img" alt="<?= htmlspecialchars($testimonial['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/default-testimonial.jpg'">
                                    <h3><?= htmlspecialchars($testimonial['name']) ?></h3>
                                    <p style="color: black;"><?= htmlspecialchars($testimonial['message']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <div id="footer-placeholder"></div>

    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
    <script>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.packages-slider');
            const prevBtn = document.querySelector('.packages-slider-container .slider-nav-prev1');
            const nextBtn = document.querySelector('.packages-slider-container .slider-nav-next2');
            const packageCards = document.querySelectorAll('.packages-slider .package-card');

            if (!slider || !prevBtn || !nextBtn || packageCards.length === 0) return;

            let position = 0;
            let isPaused = false;

            const getScrollAmount = () => {
                const cardWidth = packageCards[0].offsetWidth + 30;
                return cardWidth;
            };

            const getVisibleCards = () => {
                const windowWidth = window.innerWidth;
                if (windowWidth < 768) return 1;
                else if (windowWidth < 992) return 2;
                else if (windowWidth < 1200) return 3;
                else return 4;
            };

            const updateButtonVisibility = () => {
                if (position === 0) {
                    prevBtn.style.display = 'none';
                } else {
                    prevBtn.style.display = 'flex';
                }

                const maxPosition = -(packageCards.length * getScrollAmount() - slider.offsetWidth);
                if (position <= maxPosition) {
                    nextBtn.style.display = 'none';
                } else {
                    nextBtn.style.display = 'flex';
                }
            };

            updateButtonVisibility();

            prevBtn.addEventListener('click', () => {
                const visibleCount = getVisibleCards();
                const scrollAmount = getScrollAmount() * visibleCount;
                position += scrollAmount;

                if (position > 0) {
                    position = 0;
                }

                slider.scrollTo({
                    left: -position,
                    behavior: 'smooth'
                });

                updateButtonVisibility();
            });

            nextBtn.addEventListener('click', () => {
                const visibleCount = getVisibleCards();
                const scrollAmount = getScrollAmount() * visibleCount;
                position -= scrollAmount;

                const maxPosition = -(packageCards.length * getScrollAmount() - slider.offsetWidth);
                if (position < maxPosition) {
                    position = maxPosition;
                }

                slider.scrollTo({
                    left: -position,
                    behavior: 'smooth'
                });

                updateButtonVisibility();
            });

            window.addEventListener('resize', () => {
                const maxPosition = -(packageCards.length * getScrollAmount() - slider.offsetWidth);
                if (position < maxPosition) {
                    position = maxPosition;
                    slider.scrollTo({
                        left: -position,
                        behavior: 'auto'
                    });
                }

                updateButtonVisibility();
            });

            slider.addEventListener('mouseenter', () => {
                isPaused = true;
            });

            slider.addEventListener('mouseleave', () => {
                isPaused = false;
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const testimonialSwiper = new Swiper('.testimonial-swiper', {
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                spaceBetween: 50,
                slidesPerView: 1,
            });
        });
    </script>

    <script>
        document.querySelectorAll('.single_counter').forEach(counter => {
            counter.addEventListener('mouseenter', function() {
                const wrapper = this.querySelector('.counter_wrapper');
                const randomRotateY = (Math.random() * 5) - 2.5;
                wrapper.style.transform = `translateY(-15px) translateZ(20px) rotateX(10deg) rotateY(${randomRotateY}deg)`;
            });

            counter.addEventListener('mouseleave', function() {
                const wrapper = this.querySelector('.counter_wrapper');
                wrapper.style.transform = '';
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function isInViewport(element) {
                const rect = element.getBoundingClientRect();
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.75 &&
                    rect.bottom >= 0
                );
            }

            function handleScroll() {
                const teamSection = document.getElementById('team');

                if (isInViewport(teamSection)) {
                    const subtitle = teamSection.querySelector('.section-subtitle');
                    const title = teamSection.querySelector('.section-title');
                    const paragraph = teamSection.querySelector('.g');
                    const flexDiv = teamSection.querySelector('div[style="display: flex;"]');
                    const image = teamSection.querySelector('.meditation-image');

                    if (subtitle) subtitle.classList.add('animate-from-right');
                    if (title) title.classList.add('animate-from-right');
                    if (paragraph) paragraph.classList.add('animate-from-right');
                    if (flexDiv) flexDiv.classList.add('animate-from-right');
                    if (image) image.classList.add('animate-from-left');

                    window.removeEventListener('scroll', handleScroll);
                }
            }

            window.addEventListener('scroll', handleScroll);
            handleScroll();
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const aboutContent = document.querySelector('#about .about_content');
                        if (aboutContent) {
                            aboutContent.classList.add('animate-from-right');
                        }

                        const paragraphs = document.querySelectorAll('#about p');
                        paragraphs.forEach(p => {
                            p.classList.add('animate-from-right');
                        });

                        const button = document.querySelector('#about .about_btn');
                        if (button) {
                            button.classList.add('animate-from-right');
                        }

                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.2,
                rootMargin: "0px 0px -100px 0px"
            });

            const aboutSection = document.getElementById('about');
            if (aboutSection) {
                observer.observe(aboutSection);
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.services-slider');
            const prevBtn = document.querySelector('.slider-nav-prev');
            const nextBtn = document.querySelector('.slider-nav-next');
            const serviceCards = document.querySelectorAll('.services-slider .col-lg-3');

            if (!slider || !prevBtn || !nextBtn || serviceCards.length === 0) return;

            let position = 0;
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';

            const getScrollAmount = () => {
                const windowWidth = window.innerWidth;
                if (windowWidth < 768) {
                    return slider.parentElement.offsetWidth;
                } else {
                    const cardWidth = serviceCards[0].offsetWidth + 30;
                    return cardWidth;
                }
            };

            const getVisibleCards = () => {
                const windowWidth = window.innerWidth;
                const cardWidth = serviceCards[0].offsetWidth + 30;
                const containerWidth = slider.parentElement.offsetWidth;

                if (windowWidth < 768) {
                    return 1;
                } else if (windowWidth < 992) {
                    return 2;
                } else if (windowWidth < 1200) {
                    return 3;
                } else {
                    return Math.floor(containerWidth / cardWidth);
                }
            };

            const updateButtonVisibility = () => {
                const visibleCards = getVisibleCards();
                const totalCards = serviceCards.length;
                const containerWidth = slider.parentElement.offsetWidth;
                const totalContentWidth = totalCards * (window.innerWidth < 768 ? containerWidth : getScrollAmount());

                if (totalContentWidth <= containerWidth || totalCards <= visibleCards) {
                    prevBtn.style.display = 'none';
                    nextBtn.style.display = 'none';
                    return;
                }

                if (position === 0) {
                    prevBtn.style.display = 'none';
                } else {
                    prevBtn.style.display = 'flex';
                }

                const maxPosition = -(totalContentWidth - containerWidth);
                if (position <= maxPosition) {
                    nextBtn.style.display = 'none';
                } else {
                    nextBtn.style.display = 'flex';
                }
            };

            updateButtonVisibility();

            prevBtn.addEventListener('click', () => {
                const visibleCount = getVisibleCards();
                const scrollAmount = getScrollAmount() * visibleCount;
                position += scrollAmount;

                if (position > 0) {
                    position = 0;
                }

                slider.scrollTo({
                    left: -position,
                    behavior: 'smooth'
                });

                updateButtonVisibility();
            });

            nextBtn.addEventListener('click', () => {
                const visibleCount = getVisibleCards();
                const scrollAmount = getScrollAmount() * visibleCount;
                position -= scrollAmount;

                const totalCards = serviceCards.length;
                const containerWidth = slider.parentElement.offsetWidth;
                const totalContentWidth = totalCards * (window.innerWidth < 768 ? containerWidth : getScrollAmount());
                const maxPosition = -(totalContentWidth - containerWidth);

                if (position < maxPosition) {
                    position = maxPosition;
                }

                slider.scrollTo({
                    left: -position,
                    behavior: 'smooth'
                });

                updateButtonVisibility();
            });

            window.addEventListener('resize', () => {
                const totalCards = serviceCards.length;
                const containerWidth = slider.parentElement.offsetWidth;
                const totalContentWidth = totalCards * (window.innerWidth < 768 ? containerWidth : getScrollAmount());
                const maxPosition = -(totalContentWidth - containerWidth);

                if (position < maxPosition) {
                    position = maxPosition;
                    slider.scrollTo({
                        left: -position,
                        behavior: 'auto'
                    });
                }

                updateButtonVisibility();
            });
        });
    </script>
</body>

</html>