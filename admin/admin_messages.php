<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php';

// Check if admin is logged in
if (!isLoggedIn()) {
    redirect('admin_login.php');
}

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $db->delete('contact_messages', 'id = :id', ['id' => $_GET['delete']]);
        $success_message = displaySuccess('Message deleted successfully.');
    } catch (Exception $e) {
        error_log("Error deleting message: " . $e->getMessage());
        $error_message = displayError('Error deleting message. Please try again.');
    }
}

// Fetch all messages
$messages = $db->select("SELECT * FROM contact_messages ORDER BY created_at DESC");
$pageTitle = 'Contact Messages';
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
            font-size: 22px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: var(--background);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table th {
            text-align: left;
            padding: var(--spacing-md);
            background-color: var(--background-alt);
            color: var(--text-dark);
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table td {
            padding: var(--spacing-md);
            border-top: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .table tr {
            transition: var(--transition);
        }

        .table tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
            transform: translateY(-2px);
        }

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

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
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

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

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

            .table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 18px;
            }

            .btn {
                padding: 6px 12px;
                font-size: 12px;
            }

            .btn-sm {
                padding: 4px 8px;
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
   <?php include '../includes/sidebar_template.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= $pageTitle ?></h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
        
        <div id="alert-container">
            <?php 
            if (isset($success_message)) {
                echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i>' . $success_message . '</div>';
            }
            if (isset($error_message)) {
                echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>' . $error_message . '</div>';
            }
            ?>
        </div>
        
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Contact Messages</h2>
            </div>
            <?php if (empty($messages)): ?>
                <div class="alert alert-info">No messages found.</div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Trip</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td><?= htmlspecialchars($msg['id']) ?></td>
                                <td><?= htmlspecialchars($msg['name']) ?></td>
                                <td><?= htmlspecialchars($msg['phone']) ?></td>
                                <td><?= htmlspecialchars($msg['email']) ?></td>
                                <td><?= htmlspecialchars($msg['country']) ?></td>
                                <td><?= htmlspecialchars($msg['message']) ?></td>
                                <td><?= htmlspecialchars($msg['created_at']) ?></td>
                                <td>
                                    <a href="?delete=<?= $msg['id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this message?');">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <!-- <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a> -->
        </div>
    </div>
</body>
</html>