<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

try {
    $blog_posts = $db->select("SELECT * FROM blog_posts ORDER BY created_at DESC");
} catch (Exception $e) {
    $error = "Failed to load blog posts: " . $e->getMessage();
    error_log($error);
    $blog_posts = [];
}
$pageTitle = 'Blog Management';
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

        .table .actions {
            display: flex;
            gap: var(--spacing-sm);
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

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #d4b01a;
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .btn-info:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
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
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">All Blog Posts</h2>
                <a href="add-blog.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Post
                </a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="blog-posts-table">
                    <?php if (empty($blog_posts)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No blog posts found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($blog_posts as $post): ?>
                            <tr data-post-id="<?= $post['id'] ?>">
                                <td><?= htmlspecialchars($post['title']) ?></td>
                                <td><?= htmlspecialchars($post['category']) ?></td>
                                <td><?= htmlspecialchars($post['author_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($post['date'])) ?></td>
                                <td class="actions">
                                    <a href="edit-blog.php?id=<?= $post['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                                    <a href="javascript:void(0);" class="btn btn-danger btn-sm delete-post" data-id="<?= $post['id'] ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script>
        // Fallback to CDN if local jQuery fails
        if (typeof jQuery == 'undefined') {
            document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
            console.log('Local jQuery failed, loading from CDN');
        }
    </script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            if (typeof jQuery === 'undefined') {
                console.error('jQuery is not loaded, delete functionality will not work');
                return;
            }
            console.log('jQuery loaded, binding delete-post click handler');

            $('.delete-post').on('click', function() {
                const postId = $(this).data('id');
                const row = $(this).closest('tr');
                console.log('Delete button clicked for post ID:', postId);

                if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
                    console.log('Sending AJAX request to delete-blog.php with ID:', postId);
                    $.ajax({
                        url: 'delete-blog.php',
                        type: 'POST',
                        data: { id: postId },
                        dataType: 'json',
                        success: function(response) {
                            console.log('AJAX success, response:', response);
                            if (response.success) {
                                // Remove the row from the table
                                row.fadeOut(400, function() {
                                    $(this).remove();
                                    console.log('Row removed for post ID:', postId);
                                    // If table is empty, show "No blog posts found"
                                    if ($('#blog-posts-table tr').length === 0) {
                                        $('#blog-posts-table').html('<tr><td colspan="5" class="text-center">No blog posts found</td></tr>');
                                        console.log('Table is empty, showing "No blog posts found"');
                                    }
                                });
                                // Show success message
                                $('#alert-container').html(`
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i> Blog deleted successfully
                                    </div>
                                `);
                                console.log('Success message displayed');
                                // Remove success message after 3 seconds
                                setTimeout(function() {
                                    $('#alert-container .alert-success').fadeOut(400, function() {
                                        $(this).remove();
                                        console.log('Success message removed');
                                    });
                                }, 3000);
                            } else {
                                // Show error message
                                $('#alert-container').html(`
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-circle"></i> ${response.error || 'Failed to delete blog post'}
                                    </div>
                                `);
                                console.log('Error message displayed:', response.error || 'Failed to delete blog post');
                                // Remove error message after 3 seconds
                                setTimeout(function() {
                                    $('#alert-container .alert-danger').fadeOut(400, function() {
                                        $(this).remove();
                                        console.log('Error message removed');
                                    });
                                }, 3000);
                            }
                        },
                        error: function(xhr, status, error) {
                            // Show error message on AJAX failure
                            console.error('AJAX error:', status, error, xhr.responseText);
                            $('#alert-container').html(`
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle"></i> Failed to delete blog post: ${error}
                                </div>
                            `);
                            console.log('Generic error message displayed');
                            // Remove error message after 3 seconds
                            setTimeout(function() {
                                $('#alert-container .alert-danger').fadeOut(400, function() {
                                    $(this).remove();
                                    console.log('Generic error message removed');
                                });
                            }, 3000);
                        }
                    });
                } else {
                    console.log('Deletion cancelled by user');
                }
            });
        })();
    </script>
</body>
</html>