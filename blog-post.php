<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
$error = '';

try {
    $post = $db->selectOne("SELECT * FROM blog_posts WHERE id = :id", ['id' => $post_id]);
    if (!$post) {
        $error = "Blog post not found.";
    }
} catch (Exception $e) {
    $error = "Failed to load blog post: " . $e->getMessage();
    error_log($error);
}

// Function to get image source with fallback
function getImageSrc($imagePath, $defaultImage, $placeholderUrl) {
    $basePath = dirname(__DIR__); // Root of the project (C:\xampp\htdocs\dreamscape)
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $post ? htmlspecialchars($post['title']) : 'Blog Post'; ?> - Dreamscape</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <style>
        .blog-post-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 15px;
        }
        .blog-post-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .blog-post-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .blog-post-meta {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #666;
        }
        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .blog-post-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 30px;
        }
        .blog-post-tags {
            margin-top: 20px;
            font-size: 0.9rem;
        }
        .blog-post-tags span {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 15px;
            margin-right: 5px;
            color: #2c3e50;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #2c3e50;
            font-weight: 600;
            text-decoration: none;
        }
        .back-link:hover {
            color: #EEC41E;
        }
    </style>
</head>
<body>
    <div class="blog-post-container">
        <?php if ($error): ?>
            <?php echo displayError($error); ?>
        <?php elseif ($post): ?>
            <img src="<?php echo getImageSrc($post['image'], 'assets/images/default-blog.jpg', 'https://placehold.co/800x400?text=Default+Blog+Image'); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-post-image">
            <h1 class="blog-post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="blog-post-meta">
                <img src="<?php echo getImageSrc($post['author_avatar'], 'assets/images/default-author.jpg', 'https://placehold.co/50x50?text=Author'); ?>" alt="<?php echo htmlspecialchars($post['author_name']); ?>" class="author-avatar">
                <span><?php echo htmlspecialchars($post['author_name']); ?> | <?php echo date('F j, Y', strtotime($post['date'])); ?> | <?php echo htmlspecialchars($post['category']); ?></span>
            </div>
            <div class="blog-post-content">
                <?php echo $post['content']; ?>
            </div>
            <?php if (!empty($post['tags'])): ?>
                <div class="blog-post-tags">
                    Tags: 
                    <?php 
                    $tags = explode(',', $post['tags']);
                    foreach ($tags as $tag): 
                    ?>
                        <span><?php echo htmlspecialchars(trim($tag)); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <a href="blog.php" class="back-link"><i class="lni lni-arrow-left"></i> Back to Blog</a>
    </div>

    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.4.5.2.min.js"></script>
</body>
</html>