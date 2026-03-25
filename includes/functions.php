<?php
require_once 'db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Function to get all packages
function getAllPackages() {
    global $db;
    $sql = "SELECT * FROM packages ORDER BY created_at DESC";
    return $db->select($sql);
}

// Function to get featured packages
function getFeaturedPackages($limit = 6) {
    global $db;
    $sql = "SELECT * FROM packages WHERE is_featured = 1 ORDER BY created_at DESC LIMIT ?";
    return $db->select($sql, [$limit]);
}

// Function to get a single package by ID
function getPackageById($id) {
    global $db;
    $sql = "SELECT * FROM packages WHERE id = :id";
    return $db->selectOne($sql, ['id' => $id]);
}

// Function to get package images
function getPackageImages($packageId) {
    global $db;
    $sql = "SELECT * FROM package_images WHERE package_id = :package_id";
    return $db->select($sql, ['package_id' => $packageId]);
}

// Function to handle file uploads
function uploadImage($file, $destination = 'Uploads/') {
    // Validate file
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'error' => 'Invalid image format. Allowed formats: jpg, jpeg, png, gif.'];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Image size must be less than 5MB.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error: ' . $file['error']];
    }

    // Create the upload directory if it doesn't exist
    $basePath = dirname(__DIR__);
    $fullDestination = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $destination);
    if (!file_exists($fullDestination)) {
        mkdir($fullDestination, 0755, true);
    }

    $filename = uniqid() . '_' . $file['name'];
    $uploadPath = $destination . $filename;
    $fullUploadPath = $fullDestination . $filename;

    if (move_uploaded_file($file['tmp_name'], $fullUploadPath)) {
        return ['success' => true, 'path' => $uploadPath];
    }

    return ['success' => false, 'error' => 'Failed to upload image to ' . $fullUploadPath];
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Function to display error message
function displayError($message) {
    return '<div class="alert alert-danger">' . $message . '</div>';
}

// Function to display success message
function displaySuccess($message) {
    return '<div class="alert alert-success">' . $message . '</div>';
}

// Function to process chatbot messages
function processChatbotMessage($message) {
    $message = strtolower($message);
    if (strpos($message, 'hello') !== false || strpos($message, 'hi') !== false) {
        return "Hello! How can I help you with your travel plans today?";
    } elseif (strpos($message, 'package') !== false || strpos($message, 'tour') !== false) {
        return "We have many exciting tour packages available. You can check our packages page for more information or ask me about specific destinations.";
    } elseif (strpos($message, 'contact') !== false) {
        return "You can reach our customer support at support@dreamscape.com or call us at +1-234-567-8910.";
    } elseif (strpos($message, 'book') !== false || strpos($message, 'reservation') !== false) {
        return "To book a package, please select the package you're interested in and click the 'Book Now' button. You can also contact our customer service for assistance.";
    } elseif (strpos($message, 'cancel') !== false) {
        return "For cancellation policies, please contact our customer support team. They'll be happy to assist you with your specific situation.";
    } elseif (strpos($message, 'thank') !== false) {
        return "You're welcome! Is there anything else I can help you with?";
    } else {
        return "I'm not sure I understand. Could you please rephrase your question or ask about our packages, booking process, or contact information?";
    }
}
?>