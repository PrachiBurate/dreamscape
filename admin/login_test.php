<?php
// Turn on error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include configuration
require_once '../includes/config.php';
require_once '../includes/db.php';

// Get admin user details
try {
    $sql = "SELECT * FROM admins WHERE username = 'admin'";
    $conn = $db->getConnection();
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug output
    echo "<h2>Admin User Debug Info</h2>";
    echo "<pre>";
    print_r($user);
    echo "</pre>";
    
    echo "<h2>Password Verification Test</h2>";
    $testPassword = "admin123";
    $passwordMatches = password_verify($testPassword, $user['password']);
    
    echo "Testing password: 'admin123'<br>";
    echo "Password verification result: " . ($passwordMatches ? "SUCCESS - Password matches" : "FAILED - Password does not match");
    
    // Insert a new admin user with a known password
    echo "<h2>Creating New Admin User</h2>";
    $newUsername = "newadmin";
    $newPassword = password_hash("newadmin123", PASSWORD_DEFAULT);
    
    // Check if user already exists
    $checkSql = "SELECT * FROM admins WHERE username = :username";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute(['username' => $newUsername]);
    $existingUser = $checkStmt->fetch();
    
    if ($existingUser) {
        echo "User 'newadmin' already exists. Updating password...<br>";
        $updateSql = "UPDATE admins SET password = :password WHERE username = :username";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->execute([
            'password' => $newPassword,
            'username' => $newUsername
        ]);
        echo "Password updated!";
    } else {
        echo "Creating new admin user 'newadmin'...<br>";
        $insertSql = "INSERT INTO admins (username, password, name, email) VALUES (:username, :password, :name, :email)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->execute([
            'username' => $newUsername,
            'password' => $newPassword,
            'name' => 'New Admin',
            'email' => 'newadmin@example.com'
        ]);
        echo "New admin user created!";
    }
    
    echo "<h3>New Login Credentials</h3>";
    echo "Username: newadmin<br>";
    echo "Password: newadmin123<br>";
    echo "<a href='login.php'>Go to login page</a>";
    
} catch (Exception $e) {
    echo "<h2>Error</h2>";
    echo "<p>An error occurred: " . $e->getMessage() . "</p>";
}
?>