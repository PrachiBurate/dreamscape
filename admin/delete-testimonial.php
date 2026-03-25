<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect("login.php");
}

// Get testimonial ID
$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    $_SESSION['error'] = "Invalid testimonial ID.";
    redirect("testimonials.php");
}

// Fetch testimonial to get image path
try {
    $testimonial = $db->select("SELECT image FROM testimonials WHERE id = ?", [$id])[0] ?? null;
    if (!$testimonial) {
        $_SESSION['error'] = "Testimonial not found.";
        redirect("testimonials.php");
    }

    // Delete testimonial
    $db->delete("DELETE FROM testimonials WHERE id = ?", [$id]);

    // Delete image file
    $image_path = '../Uploads/' . $testimonial['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }

    $_SESSION['success'] = "Testimonial deleted successfully.";
    redirect("testimonials.php");
} catch (Exception $e) {
    error_log("Error deleting testimonial: " . $e->getMessage());
    $_SESSION['error'] = "Failed to delete testimonial.";
    redirect("testimonials.php");
}