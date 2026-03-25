
<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$page = 'about';

$sliders = $db->select(
    "SELECT image_url FROM page_sliders WHERE page_name = :page ORDER BY id ASC",
    ['page' => $page]
);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dreamscape</title>
    <!-- Font Awesome -->
    <link
      rel="shortcut icon"
      href="assets/images/Dreamscap_Logo.png"
      type="image/png"
    />
    
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="assets/css/animate.css" />
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <!-- Line Icons CSS -->
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css" />
    <!-- Default CSS -->
    <link rel="stylesheet" href="assets/css/default.css" />
    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <!-- GSAP for advanced animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/ScrollTrigger.min.js"></script>
    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet"
    />

    <style>
      .back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background-color: #eec41e; /* #3498db */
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
    background-color: #eec41e; /* #5dade2 */
    transform: translateY(-5px);
}

        html, body {
  overflow-x: hidden;

}
      /* Base Styles */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      :root {
        --primary: #2c3e50;
        --primary-light: #34495e;
        --secondary: #3498db;
        --secondary-light: #5dade2;
        --accent: #1abc9c;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --white: #ffffff;
        --light-bg: #f8f9fa;
        --dark-shadow: rgba(0, 0, 0, 0.1);
      }

      body {
        font-family: "Poppins", sans-serif;
        color: var(--text-dark);
        background-color: var(--light-bg);
        overflow-x: hidden;
      }

      .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 5;
      }

      /* Page Header Styles */
      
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


      /* Fix spacing after page header */
      .page-header + .about-intro {
        margin-top: 0;
        padding-top: 80px;
      }

      /* About Intro Section */
      .about-intro {
        padding: 80px 0;
        position: relative;
        background-color: var(--white);
      }

      .about-intro-content {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        position: relative;
        z-index: 5;
      }

      .about-image-container {
        flex: 0 0 50%;
        padding-right: 40px;
        position: relative;
      }

      .about-main-image-wrapper {
        position: relative;
        padding: 15px;
        background-color: var(--white);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
        border-radius: 15px;
        transform: perspective(1000px) rotateY(3deg) rotateX(3deg);
        transition: all 0.7s cubic-bezier(0.33, 1, 0.68, 1);
      }

      .about-main-image-wrapper::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(
          135deg,
          var(--primary) 0%,
          var(--primary-light) 100%
        );
        opacity: 0.05;
        border-radius: 15px;
      }

      .about-main-image {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        opacity: 0;
        transform: translateY(30px);
      }

      .about-main-image img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: 10px;
        transform: scale(1.05);
        transition: transform 0.7s cubic-bezier(0.33, 1, 0.68, 1);
        filter: brightness(1.03) contrast(1.05);
      }

      .about-main-image:hover img {
        transform: scale(1);
      }

      .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(
          to top,
          rgba(44, 62, 80, 0.5),
          rgba(44, 62, 80, 0)
        );
        opacity: 0;
        transition: opacity 0.5s ease;
        border-radius: 10px;
      }

      .about-main-image:hover .image-overlay {
        opacity: 1;
      }

      .image-shine {
        position: absolute;
        top: -100%;
        left: -100%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
          45deg,
          rgba(255, 255, 255, 0) 0%,
          rgba(255, 255, 255, 0.05) 25%,
          rgba(255, 255, 255, 0.1) 50%,
          rgba(255, 255, 255, 0.05) 75%,
          rgba(255, 255, 255, 0) 100%
        );
        transform: rotate(45deg);
        animation: shineEffect 5s infinite;
        opacity: 0;
      }

      @keyframes shineEffect {
        0% {
          top: -100%;
          left: -100%;
        }
        100% {
          top: 100%;
          left: 100%;
        }
      }

      .image-border {
        position: absolute;
        width: calc(100% + 20px);
        height: calc(100% + 20px);
        top: -10px;
        left: -10px;
        border: 2px solid var(--secondary);
        border-radius: 15px;
        z-index: -1;
        opacity: 0;
        transform: scale(1.05);
        transition: all 0.5s ease;
      }

      .about-main-image:hover .image-border {
        opacity: 0.2;
        transform: scale(1);
      }

      .image-caption {
        position: absolute;
        bottom: -60px;
        left: 0;
        width: 100%;
        padding: 15px;
        background-color: var(--white);
        color: var(--text-dark);
        border-radius: 0 0 10px 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transform: translateY(0);
        transition: transform 0.5s cubic-bezier(0.33, 1, 0.68, 1);
        z-index: 10;
        opacity: 0;
        font-weight: 500;
        text-align: center;
      }

      .about-main-image:hover .image-caption {
        transform: translateY(-60px);
        opacity: 1;
      }

      .image-decoration {
        position: absolute;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #ffbf00 0%, #ffc107 0%);
        opacity: 0.1;
        border-radius: 50%;
        z-index: -1;
      }

      .decoration-1 {
        top: -30px;
        left: -30px;
      }

      .decoration-2 {
        bottom: -20px;
        right: -20px;
        width: 70px;
        height: 70px;
      }

      .about-text-container {
        flex: 0 0 50%;
        padding-left: 40px;
      }

      .section-subtitle {
        font-size: 16px;
        font-weight: 600;
        color:#EEC41E;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 20px;
        display: inline-block;
        position: relative;
        padding-left: 40px;
        opacity: 0;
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

      .section-title {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 30px;
        color: var(--primary);
        line-height: 1.2;
        opacity: 0;
        transform: translateY(30px);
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

      .section-title span {
        color: #EEC41E;
        position: relative;
        display: inline-block;
        font-weight: 800;
      }

      .section-title span::after {
        content: "";
        position: absolute;
        width: 100%;
        height: 8px;
        background-color: rgba(192, 192, 13, 0.1);
        bottom: 5px;
        left: 0;
        z-index: -1;
      }

      .section-text {
        font-size: 16px;
        line-height: 1.8;
        color: var(--text-light);
        margin-bottom: 30px;
        opacity: 0;
        transform: translateY(30px);
      }

      .about-features {
        margin-top: 40px;
        opacity: 0;
        transform: translateY(30px);
      }

      .feature-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
        transition: all 0.3s ease;
      }

      .feature-item:hover {
        transform: translateX(10px);
      }

      .feature-icon {
        min-width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: rgba(210, 244, 21, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color:  #EEC41E;
        font-size: 20px;
        margin-right: 20px;
        transition: all 0.3s ease;
      }

      .feature-item:hover .feature-icon {
        background-color:#EEC41E;
        color: var(--white);
        transform: rotate(360deg);
      }

      .feature-text h4 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--primary);
      }

      .feature-text p {
        font-size: 14px;
        color: var(--text-light);
        line-height: 1.6;
      }

      /* About Experience Section */
      .about-experience {
        padding: 80px 0;
        background-color: var(--light-bg);
        position: relative;
        overflow: hidden;
      }

      .experience-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%232c3e50' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.5;
        z-index: 1;
      }

      .experience-content {
        display: flex;
        flex-wrap: wrap;
        position: relative;
        z-index: 5;
      }

      .experience-numbers {
        flex: 0 0 50%;
        padding-right: 30px;
      }

      .experience-header {
        margin-bottom: 50px;
      }

      .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
      }

      .stat-item {
        background-color: var(--white);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(30px);
      }

      .stat-item::before {
        content: "";
        position: absolute;
        width: 100%;
        height: 5px;
        bottom: 0;
        left: 0;
        background: linear-gradient(45deg, var(--secondary), var(--accent));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
      }

      .stat-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
      }

      .stat-item:hover::before {
        transform: scaleX(1);
      }

      .stat-icon {
        font-size: 40px;
        color: #eec41e;
        margin-bottom: 20px;
        transition: all 0.3s ease;
      }

      .stat-item:hover .stat-icon {
        transform: scale(1.2);
      }

      .stat-number {
        font-size: 48px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 10px;
        display: inline-flex;
        align-items: baseline;
      }

      .stat-number span {
        font-size: 24px;
        margin-left: 5px;
      }

      .stat-text {
        font-size: 16px;
        color: var(--text-light);
        font-weight: 500;
      }

      .experience-progress {
        flex: 0 0 50%;
        padding-left: 30px;
      }

      .progress-item {
        margin-bottom: 40px;
        opacity: 0;
        transform: translateY(30px);
      }

      .progress-title {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
      }

      .progress-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--primary);
      }

      .progress-value {
        font-size: 18px;
        font-weight: 700;
        color: #eec41e;
      }

      .progress-bar {
        height: 10px;
        background-color: rgba(52, 152, 219, 0.1);
        border-radius: 5px;
        overflow: hidden;
        position: relative;
      }

      .progress-fill {
        height: 100%;
        width: 0;
        border-radius: 5px;
        background: linear-gradient(45deg, #798aae, #1b2f5c);
        position: relative;
      }

      /* Team Section */
      .team-section {
        padding: 80px 0;
        background-color: var(--white);
        position: relative;
      }

      .team-header {
        text-align: center;
        margin-bottom: 70px;
      }

      .team-grid {
        display: flex;
        justify-content: center;
        gap: 50px;
        max-width: 800px;
        margin: 0 auto;
      }

      .team-member {
        width: 350px;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        opacity: 0;
        transform: translateY(30px);
      }

      .team-member:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
      }

      .member-image {
        position: relative;
        overflow: hidden;
      }

      .member-image img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        transition: all 0.5s ease;
      }

      .team-member:hover .member-image img {
        transform: scale(1.1);
      }

      .member-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: linear-gradient(
          to top,
          rgba(44, 62, 80, 0.8) 0%,
          rgba(44, 62, 80, 0) 70%
        );
        opacity: 0;
        transition: opacity 0.3s ease;
      }

      .team-member:hover .member-overlay {
        opacity: 1;
      }

      .member-social {
        position: absolute;
        width: 100%;
        bottom: -50px;
        left: 0;
        display: flex;
        justify-content: center;
        gap: 15px;
        transition: bottom 0.3s ease;
      }

      .team-member:hover .member-social {
        bottom: 30px;
      }

      .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 16px;
        transition: all 0.3s ease;
      }

      .social-icon:hover {
        background-color: var(--secondary);
        color: var(--white);
        transform: translateY(-5px);
      }

      .member-info {
        padding: 25px 20px;
        text-align: center;
        background-color: var(--white);
        position: relative;
        z-index: 2;
      }

      .member-name {
        font-size: 22px;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 5px;
      }

      .member-position {
        font-size: 16px;
        color:#eec41e;
        font-weight: 500;
      }

      /* FAQ Section */
      .faq-section {
        padding: 80px 0;
        background-color: #f8f9fa;
      }

      .faq-section .section-title {
        display: block;
        text-align: center;
        margin: 0 auto 30px;
        width: 100%;
        font-size: 36px;
        font-weight: 700;
        color: #2c3e50;
        position: relative;
        opacity: 1;
      }

      .faq-section .section-title::after {
        content: "";
        position: absolute;
        width: 50px;
        height: 3px;
        background-color: #eec41e;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
      }

      .faq-container {
        max-width: 800px;
        margin: 0 auto;
      }

      .faq-item {
        background-color: #fff;
        border-radius: 10px;
        margin-bottom: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        transform: translateY(20px);
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: calc(var(--item-index, 0) * 0.1s);
      }

      .faq-question {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        position: relative;
        transition: all 0.3s ease;
      }

      .faq-question h3 {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
        padding-right: 30px;
        transition: color 0.3s ease;
      }

      .faq-icon {
        position: absolute;
        right: 20px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color:#fef8e5;
        display: flex;
        align-items: center;
        justify-content: center;
        color:#eec41e;
        font-size: 12px;
        transition: all 0.3s ease;
      }

      .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.44, 0.05, 0.17, 0.97);
      }

      .faq-answer p {
        padding: 0 20px 20px;
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #7f8c8d;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease 0.2s;
      }

      .faq-item.active .faq-question {
        background-color: rgba(52, 152, 219, 0.05);
      }

      .faq-item.active .faq-question h3 {
        color: #3498db;
      }

      .faq-item.active .faq-icon {
        background-color: #3498db;
        color: #fff;
        transform: rotate(135deg);
      }

      .faq-item.active .faq-answer {
        max-height: 300px;
      }

      .faq-item.active .faq-answer p {
        opacity: 1;
        transform: translateY(0);
      }

      .faq-item:hover .faq-question h3 {
        color: #3498db;
      }

      .faq-item:hover .faq-icon {
        background-color: #3498db;
        color: #fff;
      }

      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

    

      .social li {
        display: inline-block;
        margin-right: 10px;
      }

      .social a {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--white);
        transition: all 0.3s ease;
      }

      .social a:hover {
        background-color: var(--secondary);
        transform: translateY(-5px);
      }

    
      .subscribe_form input {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 14px;
      }

      .subscribe_form button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: var(--secondary);
        color: var(--white);
        cursor: pointer;
        transition: all 0.3s ease;
      }

      .subscribe_form button:hover {
        background-color: var(--secondary-light);
      }

      /* Responsive Styles */
      @media (max-width: 991px) {
        .about-image-container,
        .about-text-container,
        .experience-numbers,
        .experience-progress {
          flex: 0 0 100%;
          padding: 0;
        }

        .about-image-container {
          margin-bottom: 50px;
        }

        .experience-progress {
          margin-top: 50px;
        }

        .team-grid {
          flex-direction: column;
          align-items: center;
        }

        .team-member {
          width: 100%;
          max-width: 350px;
          margin-bottom: 30px;
        }
      }

      @media (max-width: 767px) {
        .page-header {
          height: 400px;
        }

        .page-header h1 {
          font-size: 36px;
        }

        .page-header p {
          font-size: 16px;
        }

        .section-title {
          font-size: 32px;
        }

        .stats-grid {
          grid-template-columns: 1fr;
        }

        .about-intro,
        .about-experience,
        .team-section,
        .faq-section {
          padding: 60px 0;
        }

        .faq-question {
          padding: 15px;
        }

        .faq-icon {
          right: 15px;
        }

        .faq-answer p {
          padding: 0 15px 15px;
        }
      }





    </style>
  </head>

  <body>
    <!-- Page Header -->
    <!-- Page Header -->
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


    <!-- About Intro Section -->
    <section class="about-intro">
      <div class="container">
   
        <!-- <div class="page-header-content">
          <h1>About Us</h1>
          <p>
            Learn more about our travel agency, our mission, and the team behind
            your amazing travel experiences.
          </p>
          <div class="breadcrumb-nav">
            <a href="index.php" class="breadcrumb-link">Home</a>
            <span class="breadcrumb-separator">></span>
            <span class="breadcrumb-current">About</span>
          </div>
        </div> -->

        <!-- About Intro Content -->
        <div class="about-intro-content">
          <!-- Image Container -->
          <div class="about-image-container">
            <div class="about-main-image-wrapper" id="image-wrapper">
              <div class="image-decoration decoration-1"></div>
              <div class="image-decoration decoration-2"></div>
              <div class="about-main-image" id="about-main-image">
                <img src="assets/images/about_image.jpg" alt="Our Journey" />
                <div class="image-overlay"></div>
                <div class="image-border"></div>
                <div class="image-shine"></div>
                <div class="image-caption">
                  Crafting unforgettable travel experiences since 2010
                </div>
              </div>
            </div>
          </div>

          <!-- Text Container -->
          <div class="about-text-container">
            <span class="section-subtitle" id="intro-subtitle">Our Story</span>
            <h2 class="section-title" id="intro-title">
              Creating <span>Memorable Journeys</span> Since 2012
            </h2>
            <p class="section-text" id="intro-text-1">
             At Dreamscape Holidays, we turn travel dreams into lasting memories. Since 2012, we’ve been crafting unique journeys that go beyond the ordinary — from the peaks of the Himalayas to the golden sands of Dubai. Every trip is designed with care, passion, and a touch of luxury to make your experience truly unforgettable.
            </p>
            <p class="section-text" id="intro-text-2">
             With years of exploration and thousands of happy travelers, we continue to discover hidden gems and create stories worth sharing. Let us take you on a journey where every moment is special.

            </p>

            <div class="about-features" id="intro-features">
              <div class="feature-item">
                <div class="feature-icon">
                  <i class="fas fa-route"></i>
                </div>
                <div class="feature-text">
                  <h4>Personalized Itineraries</h4>
                  <p> Custom travel plans designed around you.</p>
                </div>
              </div>

              <div class="feature-item">
                <div class="feature-icon">
                  <i class="fas fa-gem"></i>
                </div>
                <div class="feature-text">
                  <h4>Premium Experience</h4>
                  <p> Luxury stays and exclusive adventures.</p>
                </div>
              </div>

              <div class="feature-item">
                <div class="feature-icon">
                  <i class="fas fa-headset"></i>
                </div>
                <div class="feature-text">
                  <h4>24/7 Support</h4>
                  <p> Expert help, anytime you need it.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    

    <!-- Experience Section -->
    <section class="about-experience">
      <div class="experience-bg"></div>
      <div class="container">
        <div class="experience-content">
          <div class="experience-numbers">
            <div class="experience-header">
              <span class="section-subtitle" id="exp-subtitle"
                >Our Expertise</span
              >
              <h2 class="section-title" id="exp-title">
                Years of <span>Excellence</span> in Travel
              </h2>
            </div>
            <div class="stats-grid">
              <div class="stat-item" id="stat-1">
                <div class="stat-icon">
                  <i class="fas fa-globe-americas"></i>
                </div>
                <div class="stat-number">
                  <span class="counter" data-count="100">0</span>
                  <span>+</span>
                </div>
                <div class="stat-text"> Exquisite Destinations</div>
              </div>
              <div class="stat-item" id="stat-2">
                <div class="stat-icon">
                  <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">
                  <span class="counter" data-count="15000">0</span>
                  <span>+</span>
                </div>
                <div class="stat-text"> Delighted Travelers</div>
              </div>
              <div class="stat-item" id="stat-3">
                <div class="stat-icon">
                  <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number">
                  <span class="counter" data-count="13">0</span>
                  <span>+</span>
                </div>
                <div class="stat-text"> Years of Expertise</div>
              </div>
              <div class="stat-item" id="stat-4">
                <div class="stat-icon">
                  <i class="fas fa-award"></i>
                </div>
                <div class="stat-number">
                  <span class="counter" data-count="25">0</span>
                  <span>+</span>
                </div>
                <div class="stat-text"> Prestigious Awards</div>
              </div>
            </div>
          </div>
          <div class="experience-progress">
            <div class="experience-header">
              <span class="section-subtitle" id="skill-subtitle"
                >Our Expertise</span
              >
              <h2 class="section-title" id="skill-title">
                Professional <span>Excellence</span> in Every Journey
              </h2>
            </div>
            <div class="progress-item" id="progress-1">
              <div class="progress-title">
                <span class="progress-name">Luxury Travel Planning</span>
                <span class="progress-value">95%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" data-width="95"></div>
              </div>
            </div>
            <div class="progress-item" id="progress-2">
              <div class="progress-title">
                <span class="progress-name">Adventure Excursions</span>
                <span class="progress-value">90%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" data-width="90"></div>
              </div>
            </div>
            <div class="progress-item" id="progress-3">
              <div class="progress-title">
                <span class="progress-name">Cultural Immersion</span>
                <span class="progress-value">85%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" data-width="85"></div>
              </div>
            </div>
            <div class="progress-item" id="progress-4">
              <div class="progress-title">
                <span class="progress-name">Customer Satisfaction</span>
                <span class="progress-value">98%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" data-width="98"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
      <div class="container">
        <div class="team-header">
          <h2 class="section-title" id="team-title">
            The <span>Experts</span> Behind Your Journey
          </h2>
          <p
            class="section-text"
            id="team-text"
            style="max-width: 700px; margin: 0 auto"
          >
           At Dreamscape Holidays, our dedicated team of travel specialists brings years of expertise, passion, and personalized care to every journey we create. From meticulous planning to flawless execution, we are committed to crafting exceptional travel experiences, ensuring your adventure is as seamless as it is unforgettable.
          </p>
        </div>
        <div class="team-grid">
          <div class="team-member" id="team-1">
            <div class="member-image">
              <img src="assets/images/Falgun-Angadia.jpg" alt="Team Member" />
              <div class="member-overlay"></div>
              <div class="member-social">
                <a href="#" class="social-icon"
                  ><i class="fab fa-facebook-f"></i
                ></a>
                <a href="#" class="social-icon"
                  ><i class="fab fa-twitter"></i
                ></a>
                <a href="#" class="social-icon"
                  ><i class="fab fa-linkedin-in"></i
                ></a>
              </div>
            </div>
            <div class="member-info">
              <h3 class="member-name">Falgun Angadia</h3>
              <p class="member-position">CEO & Founder</p>
            </div>
          </div>
          <div class="team-member" id="team-2">
            <div class="member-image">
              <img src="assets/images/Harsh-Angadia.jpg" alt="Team Member" />
              <div class="member-overlay"></div>
              <div class="member-social">
                <a href="#" class="social-icon"
                  ><i class="fab fa-facebook-f"></i
                ></a>
                <a href="#" class="social-icon"
                  ><i class="fab fa-twitter"></i
                ></a>
                <a href="#" class="social-icon"
                  ><i class="fab fa-linkedin-in"></i
                ></a>
              </div>
            </div>
            <div class="member-info">
              <h3 class="member-name">Harsh Angadia</h3>
              <p class="member-position">CEO & Founder</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
      <div class="container">
        <div class="faq-header">
          <h2 class="section-title">Frequently Asked Questions</h2>
          <p style="text-align: center; max-width: 700px; margin: 0 auto 50px">
           At Dreamscape Holidays, we’re here to make your journey seamless and stress-free. Below are some of the questions we often get from our travelers.

          </p>
        </div>
        <div class="faq-container">
          <div class="faq-item">
            <div class="faq-question">
              <h3> How do I customize my travel itinerary?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
               We offer personalized travel planning — simply share your preferences, and our experts will craft an itinerary tailored to your desires and schedule.

              </p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h3>Do you handle visa and travel insurance services?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
            Yes, we provide complete assistance with visa applications and can help you secure travel insurance for peace of mind during your trip.

              </p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h3>Can I book luxury accommodations through Dreamscape?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
               Absolutely! We partner with premium hotels, resorts, and villas worldwide to ensure your stay is nothing short of exceptional.

              </p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h3>What destinations do you specialize in?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
                We curate journeys across 100+ destinations, including India, Europe, the Middle East, Africa, and exotic island getaways.

              </p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h3> Is customer support available during my trip?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
              Yes, our 24/7 support team is always ready to assist you — anytime, anywhere during your journey.

              </p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h3> Do you organize group and corporate tours?</h3>
              <div class="faq-icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
            <div class="faq-answer">
              <p>
               Yes, from family groups to corporate retreats, we design seamless group travel experiences with customized services.


              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
         <div id="footer-placeholder"></div>

    <!-- Footer Section -->
    <!-- <section id="footer" class="footer_area">
      <div class="footer_widget pt-80 pb-130">
        <div class="container">
          <div class="row">
            <div class="col-lg-4 col-md-6 order-md-1 order-lg-1">
              <div class="footer_about mt-50">
                <a href="#"
                  ><img src="assets/images/Dreamscap_Logo.png" alt="logo"
                /></a>
                <p>
                  Lorem ipsum dolor sifsddt amet, conse tetur sadipscing elitr,
                  sed diam onumy eirmod tempor invidunt ut labore et dolore magna
                  aliquya.
                </p>
                <ul class="social">
                  <li>
                    <a class="social_1" href="javascript:void(0)"
                      ><i class="lni lni-facebook-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_2" href="javascript:void(0)"
                      ><i class="lni lni-twitter-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_3" href="javascript:void(0)"
                      ><i class="lni lni-instagram-original"></i
                    ></a>
                  </li>
                  <li>
                    <a class="social_4" href="javascript:void(0)"
                      ><i class="lni lni-linkedin-original"></i
                    ></a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-4 col-md-12 order-md-3 order-lg-2">
              <div class="footer_link_wrapper d-flex flex-wrap">
                <div class="footer_link mt-45">
                  <h4 class="footer_title">Quick Link</h4>
                  <ul class="link">
                    <li class="nav-item active">
                      <a class="page-scroll" href="/index.html">Home</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#packges">Packages</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#testimonials"
                        >Testimonials</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="page-scroll" href="#contact">Contact</a>
                    </li>
                  </ul>
                </div>
                <div class="footer_link mt-45">
                  <h4 class="footer_title">Support</h4>
                  <ul class="link">
                    <li><a href="javascript:void(0)">Customer Support</a></li>
                    <li><a href="javascript:void(0)">Privacy & Policy</a></li>
                    <li><a href="javascript:void(0)">Terms & Condition</a></li>
                    <li><a href="javascript:void(0)">Forum</a></li>
                    <li><a href="javascript:void(0)">Tour Guide</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 order-md-2 order-lg-3">
              <div class="footer_subscribe mt-45">
                <h4 class="footer_title">Subscribe Newsletter</h4>
                <p>
                  Lorem ipsum dolor sit amet, consetetur sadip scing elitr, sed
                  diam.
                </p>
                <div class="subscribe_form">
                  <form action="#">
                    <input type="text" placeholder="Enter email" />
                    <button><i class="lni lni-arrow-right"></i></button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <p class="text-center mt-90">
            Designed and Developed by
            <a href="https://www.bemotion.in/">Bemotion</a>
          </p>
        </div>
      </div>
    </section> -->
     <!--====== BACK TOP TOP PART START ======-->

     <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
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


     <!--====== BACK TOP TOP PART ENDS ======-->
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
      

        // back to top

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
// back to top end


      document.addEventListener("DOMContentLoaded", function () {
        // Register GSAP ScrollTrigger plugin
        gsap.registerPlugin(ScrollTrigger);

        // Page Header Animations
        gsap.from(".page-header-content h1", {
          opacity: 0,
          y: 30,
          duration: 0.8,
          delay: 0.3,
          ease: "power2.out",
        });

        gsap.from(".page-header-content p", {
          opacity: 0,
          y: 30,
          duration: 0.8,
          delay: 0.5,
          ease: "power2.out",
        });

        gsap.from(".breadcrumb-nav", {
          opacity: 0,
          y: 20,
          duration: 0.8,
          delay: 0.7,
          ease: "power2.out",
        });

        // About Intro Animations
        gsap.to("#image-wrapper", {
          rotateY: "3deg",
          rotateX: "3deg",
          duration: 1,
          scrollTrigger: {
            trigger: ".about-intro",
            start: "top 80%",
          },
        });

        gsap.to("#about-main-image", {
          opacity: 1,
          y: 0,
          duration: 1,
          scrollTrigger: {
            trigger: ".about-intro",
            start: "top 80%",
          },
          onComplete: function () {
            gsap.to(".image-shine", {
              opacity: 0.5,
              duration: 0.5,
            });
            setInterval(function () {
              gsap.fromTo(
                ".image-shine",
                {
                  top: "-100%",
                  left: "-100%",
                  opacity: 0.5,
                },
                {
                  top: "100%",
                  left: "100%",
                  duration: 1.5,
                  ease: "power2.out",
                }
              );
            }, 5000);
          },
        });

        gsap.to(".decoration-1", {
          x: -10,
          y: -10,
          duration: 5,
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
        });

        gsap.to(".decoration-2", {
          x: 10,
          y: 10,
          duration: 5,
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
          delay: 1,
        });

        gsap.to("#intro-subtitle", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-text-1", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.4,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-text-2", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.6,
          scrollTrigger: {
            trigger: ".about-text-container",
            start: "top 80%",
          },
        });

        gsap.to("#intro-features", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.8,
          scrollTrigger: {
            trigger: ".about-features",
            start: "top 90%",
          },
        });

        // Experience Section Animations
        gsap.to("#exp-subtitle, #skill-subtitle", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".about-experience",
            start: "top 80%",
          },
        });

        gsap.to("#exp-title, #skill-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".about-experience",
            start: "top 80%",
          },
        });

        const statItems = ["#stat-1", "#stat-2", "#stat-3", "#stat-4"];
        statItems.forEach((item, index) => {
          gsap.to(item, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: 0.2 * index,
            scrollTrigger: {
              trigger: ".stats-grid",
              start: "top 80%",
            },
          });
        });

        function animateCounter(counter) {
          const target = parseInt(counter.getAttribute("data-count"));
          const duration = 2;
          gsap.to(counter, {
            textContent: target,
            duration: duration,
            ease: "power1.inOut",
            snap: { textContent: 1 },
            scrollTrigger: {
              trigger: counter.closest(".stat-item"),
              start: "top 80%",
            },
          });
        }

        document.querySelectorAll(".counter").forEach((counter) => {
          animateCounter(counter);
        });

        const progressItems = [
          "#progress-1",
          "#progress-2",
          "#progress-3",
          "#progress-4",
        ];
        progressItems.forEach((item, index) => {
          const progressItem = document.querySelector(item);
          const progressFill = progressItem.querySelector(".progress-fill");
          const targetWidth = progressFill.getAttribute("data-width");
          gsap.to(progressItem, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: 0.2 * index,
            scrollTrigger: {
              trigger: ".experience-progress",
              start: "top 80%",
            },
          });
          gsap.to(progressFill, {
            width: targetWidth + "%",
            duration: 1.5,
            delay: 0.5 + 0.2 * index,
            ease: "power2.out",
            scrollTrigger: {
              trigger: ".experience-progress",
              start: "top 80%",
            },
          });
        });

        // Team Section Animations
        gsap.to("#team-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.2,
          scrollTrigger: {
            trigger: ".team-section",
            start: "top 80%",
          },
        });

        gsap.to("#team-text", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.4,
          scrollTrigger: {
            trigger: ".team-section",
            start: "top 80%",
          },
        });

        gsap.to("#team-1", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.6,
          scrollTrigger: {
            trigger: ".team-grid",
            start: "top 80%",
          },
        });

        gsap.to("#team-2", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          delay: 0.8,
          scrollTrigger: {
            trigger: ".team-grid",
            start: "top 80%",
          },
        });

        // FAQ Section Animation
        gsap.to(".faq-section .section-title", {
          opacity: 1,
          y: 0,
          duration: 0.8,
          scrollTrigger: {
            trigger: ".faq-section",
            start: "top 80%",
          },
        });

        // 3D Image Hover Effect
        const imageWrapper = document.querySelector(".about-main-image-wrapper");
        document.addEventListener("mousemove", function (e) {
          if (!isInViewport(imageWrapper)) return;
          const boundingRect = imageWrapper.getBoundingClientRect();
          const mouseX = e.clientX - boundingRect.left;
          const mouseY = e.clientY - boundingRect.top;
          const centerX = boundingRect.width / 2;
          const centerY = boundingRect.height / 2;
          const moveX = (mouseX - centerX) / 25;
          const moveY = (mouseY - centerY) / 25;
          gsap.to(imageWrapper, {
            rotateY: moveX,
            rotateX: -moveY,
            duration: 1,
            ease: "power3.out",
          });
        });

        document.addEventListener("mouseleave", function () {
          gsap.to(imageWrapper, {
            rotateY: 3,
            rotateX: 3,
            duration: 1,
            ease: "power3.out",
          });
        });

        function isInViewport(element) {
          const rect = element.getBoundingClientRect();
          return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <=
              (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <=
              (window.innerWidth || document.documentElement.clientWidth)
          );
        }

        const aboutMainImage = document.querySelector(".about-main-image");
        aboutMainImage.addEventListener("mouseenter", function () {
          gsap.to(this.querySelector("img"), {
            scale: 1,
            duration: 0.7,
            ease: "power2.out",
          });
          gsap.to(this.querySelector(".image-overlay"), {
            opacity: 1,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-border"), {
            opacity: 0.2,
            scale: 1,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-caption"), {
            transform: "translateY(-60px)",
            opacity: 1,
            duration: 0.5,
            ease: "power2.out",
          });
          gsap.fromTo(
            this.querySelector(".image-shine"),
            {
              top: "-100%",
              left: "-100%",
              opacity: 0.5,
            },
            {
              top: "100%",
              left: "100%",
              duration: 1.5,
              ease: "power2.out",
            }
          );
        });

        aboutMainImage.addEventListener("mouseleave", function () {
          gsap.to(this.querySelector("img"), {
            scale: 1.05,
            duration: 0.7,
            ease: "power2.out",
          });
          gsap.to(this.querySelector(".image-overlay"), {
            opacity: 0,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-border"), {
            opacity: 0,
            scale: 1.05,
            duration: 0.5,
          });
          gsap.to(this.querySelector(".image-caption"), {
            transform: "translateY(0)",
            opacity: 0,
            duration: 0.5,
            ease: "power2.out",
          });
        });
      });

      // FAQ Section Script
      document.addEventListener("DOMContentLoaded", function () {
        const faqItems = document.querySelectorAll(".faq-section .faq-item");
        faqItems.forEach((item, index) => {
          item.style.setProperty("--item-index", index);
          const question = item.querySelector(".faq-question");
          const answer = item.querySelector(".faq-answer");
          question.addEventListener("click", function () {
            const isActive = item.classList.contains("active");
            faqItems.forEach((faq) => {
              const faqAnswer = faq.querySelector(".faq-answer");
              if (faq === item && isActive) {
                faq.classList.remove("active");
                faqAnswer.style.maxHeight = "0px";
              } else if (faq !== item) {
                faq.classList.remove("active");
                faqAnswer.style.maxHeight = "0px";
              }
            });
            if (!isActive) {
              item.classList.add("active");
              answer.style.maxHeight = answer.scrollHeight + "px";
            }
          });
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

    <!-- banner image slider end -->
  </body>
</html>