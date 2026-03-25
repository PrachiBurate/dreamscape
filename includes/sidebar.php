<?php
// Ensure BASE_URL and SITE_NAME are defined
require_once '../includes/config.php';

// Determine the current page more reliably
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$current_page = basename($request_uri, '.php');
?>