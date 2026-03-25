<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect("login.php");
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Package ID is required";
    redirect("dashboard.php"); // Redirect to dashboard instead of packages.php
}

$packageId = intval($_GET['id']); // Ensure ID is an integer

// Verify that the package exists
try {
    $packageQuery = "SELECT id, name FROM packages WHERE id = :id";
    $package = $db->selectOne($packageQuery, ['id' => $packageId]);
    
    if (!$package) {
        $_SESSION['error'] = "Package not found";
        redirect("dashboard.php"); // Redirect to dashboard instead of packages.php
    }
    
    // Handle deletion - use raw query for debugging
    $deleteQuery = "DELETE FROM packages WHERE id = :id";
    $result = $db->query($deleteQuery, ['id' => $packageId]);
    
    if ($result) {
        $_SESSION['success'] = "Package '{$package['name']}' was deleted successfully";
    } else {
        $_SESSION['error'] = "Error: No rows affected when deleting package";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Error deleting package: " . $e->getMessage();
    error_log("Delete package error: " . $e->getMessage());
}

redirect("dashboard.php"); // Redirect to dashboard instead of packages.php