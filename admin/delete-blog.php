<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Ensure the response is JSON
header('Content-Type: application/json');

if (!isLoggedIn()) {
    error_log('Delete-blog.php: Unauthorized access attempt');
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

$post_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$response = ['success' => false, 'error' => ''];

if ($post_id) {
    try {
        $post = $db->selectOne("SELECT * FROM blog_posts WHERE id = :id", ['id' => $post_id]);
        if ($post) {
            // Delete associated images if they exist and are not defaults
            if ($post['image'] && $post['image'] !== 'assets/images/default-blog.jpg') {
                $imagePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . $post['image'];
                if (file_exists($imagePath)) {
                    if (unlink($imagePath)) {
                        error_log("Deleted blog image: " . $imagePath);
                    } else {
                        error_log("Failed to delete blog image: " . $imagePath);
                    }
                } else {
                    error_log("Blog image not found: " . $imagePath);
                }
            }
            if ($post['author_avatar'] && $post['author_avatar'] !== 'assets/images/default-author.jpg') {
                $avatarPath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . $post['author_avatar'];
                if (file_exists($avatarPath)) {
                    if (unlink($avatarPath)) {
                        error_log("Deleted author avatar: " . $avatarPath);
                    } else {
                        error_log("Failed to delete author avatar: " . $avatarPath);
                    }
                } else {
                    error_log("Author avatar not found: " . $avatarPath);
                }
            }
            $db->delete('blog_posts', "id = :id", ['id' => $post_id]);
            $response = ['success' => true];
            error_log("Successfully deleted blog post ID: " . $post_id);
        } else {
            $response = ['success' => false, 'error' => 'Blog post not found'];
            error_log("Blog post not found for ID: " . $post_id);
        }
    } catch (Exception $e) {
        $response = ['success' => false, 'error' => 'Failed to delete blog post: ' . $e->getMessage()];
        error_log("Delete-blog.php error: " . $e->getMessage());
    }
} else {
    $response = ['success' => false, 'error' => 'Invalid post ID'];
    error_log("Delete-blog.php: Invalid post ID");
}

echo json_encode($response);
exit;