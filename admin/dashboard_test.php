<?php
// Turn on error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include configuration
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check session status
session_status();

echo "<h1>Dashboard Test</h1>";
echo "<h2>Session Status</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Check if admin tables have data
echo "<h2>Database Status</h2>";
try {
    // Check packages table
    $packageCount = $db->selectOne("SELECT COUNT(*) as count FROM packages")['count'];
    echo "Packages: " . $packageCount . "<br>";
    
    // Check contact_submissions table
    $contactCount = $db->selectOne("SELECT COUNT(*) as count FROM contact_submissions")['count'];
    echo "Contact Submissions: " . $contactCount . "<br>";
    
    // Check admin users
    $adminCount = $db->selectOne("SELECT COUNT(*) as count FROM admins")['count'];
    echo "Admin Users: " . $adminCount . "<br>";
    
    $adminList = $db->select("SELECT id, username, name, email FROM admins");
    echo "<h3>Admin Users List</h3>";
    echo "<pre>";
    print_r($adminList);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>Database Error: " . $e->getMessage() . "</p>";
}

// Manual session set for testing
echo "<h2>Setting Session Variables</h2>";
$_SESSION['admin_id'] = 1; // Assuming the admin user has ID 1
$_SESSION['admin_name'] = 'Admin User';
$_SESSION['admin_username'] = 'admin';

echo "<p>Session variables set. <a href='dashboard.php'>Try the dashboard now</a></p>";
?>