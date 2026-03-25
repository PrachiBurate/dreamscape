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

// Initialize messages
$success_message = '';
$error_message = '';

if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Get current admin info
$admin_id = $_SESSION['admin_id'] ?? 0;
$admin_info = [];
try {
    $admin_info = $db->select("SELECT * FROM admins WHERE id = ?", [$admin_id])[0] ?? [];
} catch (Exception $e) {
    $error_message = "Error fetching admin information: " . $e->getMessage();
}

// Process form submission for username change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_username') {
    $new_username = $_POST['new_username'] ?? '';
    $confirm_password = $_POST['password_confirm'] ?? '';

    // Validate inputs
    if (empty($new_username)) {
        $error_message = "Username is required";
    } elseif (empty($confirm_password)) {
        $error_message = "Password confirmation is required";
    } elseif (!password_verify($confirm_password, $admin_info['password'] ?? '')) {
        $error_message = "Incorrect password";
    } else {
        try {
            // Check if username already exists
            $check = $db->select("SELECT COUNT(*) as count FROM admins WHERE username = ? AND id != ?", [$new_username, $admin_id])[0]['count'] ?? 0;

            if ($check > 0) {
                $error_message = "Username already exists";
            } else {
                // Update username
                $sql = "UPDATE admins SET username = ? WHERE id = ?";
                $result = $db->query($sql, [$new_username, $admin_id]);

                if ($result) {
                    $_SESSION['admin_name'] = $new_username;
                    $success_message = "Username updated successfully";
                    // Refresh admin info
                    $admin_info = $db->select("SELECT * FROM admins WHERE id = ?", [$admin_id])[0] ?? [];
                } else {
                    $error_message = "Failed to update username";
                }
            }
        } catch (Exception $e) {
            $error_message = "Error updating username: " . $e->getMessage();
        }
    }
}

// Process form submission for password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate inputs
    if (empty($current_password)) {
        $error_message = "Current password is required";
    } elseif (empty($new_password)) {
        $error_message = "New password is required";
    } elseif (strlen($new_password) < 6) {
        $error_message = "New password must be at least 6 characters";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "Passwords do not match";
    } elseif (!password_verify($current_password, $admin_info['password'] ?? '')) {
        $error_message = "Current password is incorrect";
    } else {
        try {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password
            $sql = "UPDATE admins SET password = ? WHERE id = ?";
            $result = $db->query($sql, [$hashed_password, $admin_id]);

            if ($result) {
                $success_message = "Password updated successfully";
                // Refresh admin info
                $admin_info = $db->select("SELECT * FROM admins WHERE id = ?", [$admin_id])[0] ?? [];
            } else {
                $error_message = "Failed to update password";
            }
        } catch (Exception $e) {
            $error_message = "Error updating password: " . $e->getMessage();
        }
    }
}

$pageTitle = 'Settings';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - <?= SITE_NAME ?> Admin</title>
    <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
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

        .menu-item:hover,
        .menu-item.active {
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

        /* Content Section Styles */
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

        /* Password Field Styles */
        .password-field {
            position: relative;
        }

        .password-field .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        .password-field .form-control {
            padding-right: 40px;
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
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
        <?php endif; ?>

        <!-- Username Change Form -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Change Username</h2>
            </div>

            <form method="post" action="">
                <input type="hidden" name="action" value="change_username">

                <div class="form-group">
                    <label for="current_username">Current Username</label>
                    <input type="text" class="form-control" id="current_username"
                        value="<?= htmlspecialchars($admin_info['username'] ?? '') ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="new_username">New Username</label>
                    <input type="text" class="form-control" id="new_username" name="new_username" required>
                </div>

                <div class="form-group password-field">
                    <label for="password_confirm">Confirm Your Password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    <i class="toggle-password fas fa-eye-slash" data-toggle="#password_confirm"></i>
                    <small class="form-text text-muted">Enter your current password to confirm this change</small>
                </div>

                <button type="submit" class="btn btn-primary">Change Username</button>
            </form>
        </div>

        <!-- Password Change Form -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Change Password</h2>
            </div>
 
            <form method="post" action="">
                <input type="hidden" name="action" value="change_password">

                <div class="form-group password-field">
                    <label for="current_password">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                    <i class="toggle-password fas fa-eye-slash" style="margin-top:15px;"data-toggle="#current_password"></i>
                </div>

                <div class="form-group password-field">
                    <label for="new_password">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                    <i class="toggle-password fas fa-eye-slash"style="margin-top:3px;" data-toggle="#new_password"></i>
                    <small class="form-text text-muted">Password must be at least 6 characters long</small>
                </div>

                <div class="form-group password-field">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    <i class="toggle-password fas fa-eye-slash" style="margin-top:15px;" data-toggle="#confirm_password"></i>
                </div>

                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle functionality
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButtons = document.querySelectorAll('.toggle-password');

            toggleButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-toggle');
                    const passwordField = document.querySelector(targetId);

                    // Toggle the password visibility
                    if (passwordField.type === 'password') {
                        passwordField.type = 'text';
                        this.classList.remove('fa-eye-slash');
                        this.classList.add('fa-eye');
                    } else {
                        passwordField.type = 'password';
                        this.classList.remove('fa-eye');
                        this.classList.add('fa-eye-slash');
                    }
                });
            });
        });
    </script>
</body>

</html>