<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
$errors = [];
$success = '';
$preview_image = '';
$preview_author_avatar = '';

try {
    $post = $db->selectOne("SELECT * FROM blog_posts WHERE id = :id", ['id' => $post_id]);
    if (!$post) {
        $errors[] = "Blog post not found.";
    }
} catch (Exception $e) {
    $errors[] = "Failed to load blog post: " . $e->getMessage();
    error_log($errors[0]);
}

$is_edit = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $post) {
    $title = sanitize($_POST['title'] ?? '');
    $excerpt = sanitize($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $author_name = sanitize($_POST['author_name'] ?? '');
    $author_role = sanitize($_POST['author_role'] ?? '');
    $date = sanitize($_POST['date'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $tags = sanitize($_POST['tags'] ?? '');
    
    $author_avatar = $post['author_avatar'] ?: 'assets/images/default-author.jpg';
    $author_avatar_uploaded = '';
    if (!empty($_FILES['author_avatar']['name'])) {
        error_log("Uploading author avatar: " . $_FILES['author_avatar']['name']);
        error_log("Temp file: " . $_FILES['author_avatar']['tmp_name']);
        $upload = uploadImage($_FILES['author_avatar'], 'admin/Uploads/');
        if ($upload['success']) {
            if ($post['author_avatar'] && $post['author_avatar'] !== 'assets/images/default-author.jpg') {
                $oldAvatarPath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . $post['author_avatar'];
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            $author_avatar = trim($upload['path'], '/\\');
            $author_avatar_uploaded = $author_avatar;
            $preview_author_avatar = BASE_URL . '/' . htmlspecialchars($author_avatar);
            error_log("Author avatar uploaded successfully to: " . $author_avatar);
        } else {
            $errors[] = $upload['error'];
            error_log("Author avatar upload failed: " . $upload['error']);
        }
    }
    
    $image = $post['image'] ?: 'assets/images/default-blog.jpg';
    $image_uploaded = '';
    if (!empty($_FILES['image']['name'])) {
        error_log("Uploading blog image: " . $_FILES['image']['name']);
        error_log("Temp file: " . $_FILES['image']['tmp_name']);
        $upload = uploadImage($_FILES['image'], 'admin/Uploads/');
        if ($upload['success']) {
            if ($post['image'] && $post['image'] !== 'assets/images/default-blog.jpg') {
                $oldImagePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . $post['image'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $image = trim($upload['path'], '/\\');
            $image_uploaded = $image;
            $preview_image = BASE_URL . '/' . htmlspecialchars($image);
            error_log("Blog image uploaded successfully to: " . $image_uploaded);
        } else {
            $errors[] = $upload['error'];
            error_log("Blog image upload failed: " . $upload['error']);
        }
    }
    
    if (empty($title)) $errors[] = "Title is required.";
    if (empty($excerpt)) $errors[] = "Excerpt is required.";
    if (empty($content)) $errors[] = "Content is required.";
    if (empty($author_name)) $errors[] = "Author name is required.";
    if (empty($date)) $errors[] = "Date is required.";
    if (empty($category)) $errors[] = "Category is required.";
    
    if (empty($errors)) {
        try {
            $db->update('blog_posts', [
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => $content,
                'author_name' => $author_name,
                'author_avatar' => $author_avatar,
                'author_role' => $author_role,
                'date' => $date,
                'image' => $image,
                'category' => $category,
                'tags' => $tags
            ], "id = :id", ['id' => $post_id]);
            $success = "Blog post updated successfully.";
            if ($image_uploaded) {
                $image_url = BASE_URL . '/' . htmlspecialchars($image_uploaded);
                $success .= " Blog image uploaded to: <a href='$image_url' target='_blank'>$image_uploaded</a>.";
            }
            if ($author_avatar_uploaded) {
                $avatar_url = BASE_URL . '/' . htmlspecialchars($author_avatar_uploaded);
                $success .= " Author avatar uploaded to: <a href='$avatar_url' target='_blank'>$author_avatar_uploaded</a>.";
            }
            $post = $db->selectOne("SELECT * FROM blog_posts WHERE id = :id", ['id' => $post_id]);
        } catch (Exception $e) {
            $errors[] = "Failed to update blog post: " . $e->getMessage();
            error_log($errors[0]);
        }
    }
}

// Function to get image source with fallback
function getImageSrc($imagePath, $defaultImage, $placeholderUrl) {
    $basePath = dirname(dirname(__DIR__));
    $fullPath = $basePath . DIRECTORY_SEPARATOR . $imagePath;
    if (file_exists($fullPath)) {
        return BASE_URL . '/' . htmlspecialchars($imagePath);
    }
    $defaultFullPath = $basePath . DIRECTORY_SEPARATOR . $defaultImage;
    if (file_exists($defaultFullPath)) {
        return BASE_URL . '/' . $defaultImage;
    }
    return $placeholderUrl;
}
$pageTitle = 'Edit Blog Post';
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

        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-group label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: var(--spacing-xs);
            display: block;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: var(--spacing-sm);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 14px;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(238, 196, 30, 0.2);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .image-preview {
            margin-top: var(--spacing-sm);
            max-width: 200px;
            max-height: 200px;
            border-radius: var(--border-radius);
            display: none;
        }

        .avatar-preview {
            margin-top: var(--spacing-sm);
            max-width: 50px;
            max-height: 50px;
            border-radius: 50%;
            display: none;
        }

        .preview-container {
            margin-top: var(--spacing-sm);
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

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #d4b01a;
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
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 18px;
            }

            .btn {
                padding: 6px 12px;
                font-size: 12px;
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
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endforeach; ?>
        
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Edit Blog Post</h2>
                <a href="adminblog.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to Blog Management
                </a>
            </div>
            <?php if ($post): ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="excerpt">Excerpt</label>
                        <textarea name="excerpt" id="excerpt" required><?php echo htmlspecialchars($post['excerpt']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea name="content" id="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="author_name">Author Name</label>
                        <input type="text" name="author_name" id="author_name" value="<?php echo htmlspecialchars($post['author_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="author_avatar">Author Avatar (max 5MB, JPEG/PNG/GIF)</label>
                        <input type="file" name="author_avatar" id="author_avatar" accept="image/*">
                       
                    </div>
                    <div class="form-group">
                        <label for="author_role">Author Role</label>
                        <input type="text" name="author_role" id="author_role" value="<?php echo htmlspecialchars($post['author_role']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($post['date']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Blog Image (max 5MB, JPEG/PNG/GIF)</label>
                        <input type="file" name="image" id="image" accept="image/*">
                       
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" name="category" id="category" value="<?php echo htmlspecialchars($post['category']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tags">Tags (comma-separated)</label>
                        <input type="text" name="tags" id="tags" value="<?php echo htmlspecialchars($post['tags']); ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Update Post</button>
                    </div>
                </form>
            <?php else: ?>
                <p>Blog post not found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function displayImagePreview(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        document.getElementById('image').addEventListener('change', function() {
            displayImagePreview(this, 'image_preview');
        });

        document.getElementById('author_avatar').addEventListener('change', function() {
            displayImagePreview(this, 'author_avatar_preview');
        });
    </script>
</body>
</html>