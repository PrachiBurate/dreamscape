<?php
// This file contains the HTML and CSS for the sidebar
// Assumes $current_page is already defined
?>
<style>
    :root {
        --primary: #eec41e;
        --text-dark: #2c3e50;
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

    /* Sidebar Styles */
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

    .menu-item:hover,
    .menu-item.active {
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--primary);
    }

    .menu-item i {
        margin-right: var(--spacing-sm);
        width: 24px;
        text-align: center;
    }

    /* Responsive Design for Sidebar */
    @media (max-width: 992px) {
        .sidebar {
            width: 220px;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            z-index: 1000;
        }
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">Dream<span>scape</span></a>
    </div>

    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?= $current_page == 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="hero-section.php" class="menu-item <?= $current_page == 'hero-section' ? 'active' : '' ?>">
            <i class="fas fa-image"></i> Hero Section
        </a>
          <a href="page-sliders.php" class="menu-item <?= $current_page == 'page-sliders' ? 'active' : '' ?>">
            <i class="fas fa-image"></i> Pages Sliders
        </a>
        
        <!-- <a href="home-packages.php" class="menu-item <?= $current_page == 'home-packages' ? 'active' : '' ?>">
            <i class="fas fa-suitcase"></i> Home Packages
        </a>
        <a href="add-home-package.php" class="menu-item <?= $current_page == 'add-home-package' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add Home Package
        </a> -->
        <a href="services.php" class="menu-item <?= $current_page == 'services' ? 'active' : '' ?>">
            <i class="fas fa-cogs"></i> Services
        </a>
        <a href="add-service.php" class="menu-item <?= $current_page == 'add-service' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add Service
        </a>
        <a href="packages.php" class="menu-item <?= $current_page == 'packages' ? 'active' : '' ?>">
            <i class="fas fa-suitcase"></i> Packages
        </a>
        <a href="add-package.php" class="menu-item <?= $current_page == 'add-package' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add Package
        </a>
         <a href="adminblog.php" class="menu-item <?= $current_page == 'adminblog' ? 'active' : '' ?>">
            <i class="fas fa-blog"></i> Blogs
        </a>
           <a href="add-blog.php" class="menu-item <?= $current_page == 'add-blog' ? 'active' : '' ?>">
            <i class="fas fa-pen"></i>Add Blogs
        </a>
        
        <a href="testimonials.php" class="menu-item <?= $current_page == 'testimonials' ? 'active' : '' ?>">
            <i class="fas fa-quote-left"></i> Testimonials
        </a>
        <a href="add-testimonial.php" class="menu-item <?= $current_page == 'add-testimonial' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add Testimonials
        </a>
         <a href="admin_messages.php" class="menu-item <?= $current_page == 'admin_messages' ? 'active' : '' ?>">
            <i class="fas fas fa-comment-dots"></i>Contact Us
        </a>
        <a href="settings.php" class="menu-item <?= $current_page == 'settings' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="<?= BASE_URL ?>" target="_blank" class="menu-item">
            <i class="fas fa-external-link-alt"></i> View Website
        </a>
        <a href="logout.php" class="menu-item <?= $current_page == 'logout' ? 'active' : '' ?>">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>