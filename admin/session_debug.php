<?php
// Turn on error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>Session Debug Info</h1>";

// Basic session info
echo "<h2>Session Information</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";
echo "Session Save Path: " . session_save_path() . "<br>";

// Display current session data
echo "<h2>Current Session Data</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Session test
echo "<h2>Session Test</h2>";
$_SESSION['test_value'] = "This is a test at " . date('Y-m-d H:i:s');
echo "Added a new test value to the session. Refresh this page to see if it persists.";

// Session cookie information
echo "<h2>Session Cookie Information</h2>";
$cookieParams = session_get_cookie_params();
echo "<pre>";
print_r($cookieParams);
echo "</pre>";

// Reset session
echo "<h2>Actions</h2>";
echo "<a href='?clear=1'>Clear session data</a>";

// Clear session if requested
if (isset($_GET['clear'])) {
    // Clear session variables
    $_SESSION = array();
    
    // Clear the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to this same page
    header("Location: session_debug.php");
    exit();
}

echo "<p>After checking your session, <a href='login.php'>try logging in again</a></p>";
?>