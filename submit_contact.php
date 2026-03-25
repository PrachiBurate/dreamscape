<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];

    try {
        // Sanitize inputs
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $country = sanitize($_POST['country'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        // Validate inputs
        if (empty($name) || empty($phone) || empty($email) || empty($country) || empty($message)) {
            $response['message'] = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Invalid email format.';
        } elseif ($country === '0') {
            $response['message'] = 'Please select a valid trip.';
        } else {
            // Insert into database
            $data = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'country' => $country,
                'message' => $message
            ];
            $db->insert('contact_messages', $data);
            $response['success'] = true;
            $response['message'] = 'Your message has been sent successfully!';
        }
    } catch (Exception $e) {
        error_log("Error in submit_contact.php: " . $e->getMessage());
        $response['message'] = 'An error occurred. Please try again later.';
    }

    // Return JSON response for AJAX
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>