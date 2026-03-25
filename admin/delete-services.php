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

// Make sure we have an ID parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid service ID provided.";
    redirect("services.php");
}

$id = $_GET['id'];

// Debug: Check the actual ID value
error_log("Attempting to delete service with ID: " . $id);

// Handle delete operation
try {
    // Check how the delete method in your DB class is implemented
    // Let's try different parameter binding approaches
    
    // Approach 1: Using named parameter (most likely format)
    $result = $db->delete("services", "id = :id", ['id' => $id]);
    
    // If your db class expects parameters without the colon in the array keys:
    // Uncomment this and comment out the line above if that doesn't work
    // $result = $db->delete("services", "id = :id", ['id' => $id]);
    
    $_SESSION['success'] = "Service deleted successfully!";
    error_log("Service deleted successfully: " . $id);
} catch (Exception $e) {
    $_SESSION['error'] = "Failed to delete service: " . $e->getMessage();
    error_log("Exception during service deletion: " . $e->getMessage() . " - SQL: id = :id, Params: ['id' => {$id}]");
}

// Redirect back to services page
redirect("services.php");
?>