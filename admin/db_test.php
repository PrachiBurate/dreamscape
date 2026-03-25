<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/config.php';
require_once '../includes/db.php';

echo "<h1>Database Test</h1>";

try {
    // Test packages table
    echo "<h2>Testing Packages Table</h2>";
    $result = $db->query("DESCRIBE packages");
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
    $packages = $db->query("SELECT * FROM packages LIMIT 1");
    echo "<h3>Sample Package Data:</h3>";
    echo "<pre>";
    print_r($packages);
    echo "</pre>";

    // Test contact_submissions table
    echo "<h2>Testing Contact Submissions Table</h2>";
    $result = $db->query("DESCRIBE contact_submissions");
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
    $contacts = $db->query("SELECT * FROM contact_submissions LIMIT 1");
    echo "<h3>Sample Contact Data:</h3>";
    echo "<pre>";
    print_r($contacts);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<div style='color: red; padding: 10px; border: 1px solid red;'>";
    echo "<h3>Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>