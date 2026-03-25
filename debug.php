<?php
// Turn on error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include config
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Page</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
        .debug-section { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        h2 { margin-top: 0; color: #333; }
        .success { color: green; }
        .error { color: red; }
        pre { background: #eee; padding: 10px; overflow: auto; }
    </style>
</head>
<body>
    <h1>Dreamscape Debug Page</h1>
    
    <div class="debug-section">
        <h2>PHP Version and Extensions</h2>
        <p>PHP Version: <?= phpversion() ?></p>
        <p>PDO Available: <?= extension_loaded('pdo') ? '<span class="success">Yes</span>' : '<span class="error">No</span>' ?></p>
        <p>PDO MySQL Available: <?= extension_loaded('pdo_mysql') ? '<span class="success">Yes</span>' : '<span class="error">No</span>' ?></p>
    </div>

    <div class="debug-section">
        <h2>Configuration Settings</h2>
        <p>BASE_URL: <?= BASE_URL ?></p>
        <p>DB_HOST: <?= DB_HOST ?></p>
        <p>DB_NAME: <?= DB_NAME ?></p>
        <p>DB_USER: <?= DB_USER ?></p>
        <p>SITE_NAME: <?= SITE_NAME ?></p>
    </div>
    
    <div class="debug-section">
        <h2>File Structure Check</h2>
        <?php
        $files = [
            'config.php' => 'includes/config.php',
            'db.php' => 'includes/db.php',
            'functions.php' => 'includes/functions.php',
            'header.php' => 'includes/header.php',
            'footer.php' => 'includes/footer.php',
            'index.php' => 'index.php',
            'style.css' => 'assets/css/style.css',
            'bootstrap.css' => 'assets/css/bootstrap.4.5.2.min.css'
        ];
        
        foreach ($files as $name => $path) {
            echo "<p>$name: " . (file_exists($path) ? '<span class="success">Found</span>' : '<span class="error">Missing</span>') . "</p>";
        }
        ?>
    </div>
    
    <div class="debug-section">
        <h2>Database Connection Test</h2>
        <?php
        try {
            require_once 'includes/db.php';
            echo "<p class='success'>Database connection file loaded successfully</p>";
            
            // Test connection
            $conn = $db->getConnection();
            echo "<p class='success'>Database connection established</p>";
            
            // Check tables
            $tables = $db->select("SHOW TABLES");
            echo "<p>Tables in the database:</p><ul>";
            if (count($tables) > 0) {
                foreach ($tables as $table) {
                    $tableName = reset($table); // Get first value
                    echo "<li>$tableName</li>";
                }
            } else {
                echo "<li class='error'>No tables found</li>";
            }
            echo "</ul>";
            
        } catch (Exception $e) {
            echo "<p class='error'>Database error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    
    <div class="debug-section">
        <h2>Package Data Check</h2>
        <?php
        try {
            require_once 'includes/functions.php';
            
            // Try getting all packages
            $packages = getAllPackages();
            echo "<p>Total packages: " . count($packages) . "</p>";
            
            if (count($packages) > 0) {
                echo "<pre>";
                print_r($packages[0]); // Show first package
                echo "</pre>";
            } else {
                echo "<p class='error'>No packages found. Try adding some through the admin panel.</p>";
            }
            
        } catch (Exception $e) {
            echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
</body>
</html>