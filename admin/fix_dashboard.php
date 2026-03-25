<?php
// This file will fix the dashboard.php file to match your database class

// Get the current dashboard.php content
$dashboardPath = __DIR__ . '/dashboard.php';
$dashboardContent = file_get_contents($dashboardPath);

// Create a backup just in case
file_put_contents($dashboardPath . '.bak', $dashboardContent);

// Replace the database query section
$newDatabaseSection = <<<'EOT'
// Get stats for dashboard
try {
    $packageCountResult = $db->selectOne("SELECT COUNT(*) as count FROM packages");
    $packageCount = $packageCountResult ? $packageCountResult['count'] : 0;
    
    $contactCountResult = $db->selectOne("SELECT COUNT(*) as count FROM contact_submissions");
    $contactCount = $contactCountResult ? $contactCountResult['count'] : 0;
    
    $unreadCountResult = $db->selectOne("SELECT COUNT(*) as count FROM contact_submissions WHERE is_read = 0");
    $unreadCount = $unreadCountResult ? $unreadCountResult['count'] : 0;

    // Get recent packages
    $recentPackages = $db->select("SELECT * FROM packages ORDER BY created_at DESC LIMIT 5");

    // Get recent contacts
    $recentContacts = $db->select("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5");
} catch (Exception $e) {
    // Set default values if there's a database error
    $packageCount = 0;
    $contactCount = 0;
    $unreadCount = 0;
    $recentPackages = [];
    $recentContacts = [];
}
EOT;

// Find the existing database query section pattern
$pattern = '/\/\/ Get stats for dashboard.*?try \{.*?\} catch \(Exception \$e\) \{.*?\}/s';

// Replace the section
$updatedContent = preg_replace($pattern, $newDatabaseSection, $dashboardContent);

// Save the updated file
file_put_contents($dashboardPath, $updatedContent);

echo "<h1>Dashboard Fixed!</h1>";
echo "<p>The dashboard.php file has been updated to match your database class implementation.</p>";
echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
?>