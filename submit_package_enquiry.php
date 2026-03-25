<?php
require_once 'includes/functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $package_id = sanitize($_POST['package_id'] ?? '');
        $name       = sanitize($_POST['name'] ?? '');
        $phone      = sanitize($_POST['phone'] ?? '');
        $email      = sanitize($_POST['email'] ?? '');
        $message    = sanitize($_POST['message'] ?? '');

        // Validation
        if (
            empty($package_id) ||
            empty($name) ||
            empty($phone) ||
            empty($email) ||
            empty($message)
        ) {
            $response['message'] = 'All fields are required.';
            echo json_encode($response);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Invalid email format.';
            echo json_encode($response);
            exit;
        }

        if (!preg_match('/^[0-9]{10}$/', $phone)) {
            $response['message'] = 'Invalid phone number.';
            echo json_encode($response);
            exit;
        }

        // Insert
        $data = [
            'country' => $package_id,
            'name'       => $name,
            'phone'      => $phone,
            'email'      => $email,
            'message'    => $message
        ];

        $db->insert('contact_messages', $data);

        $response['success'] = true;
        $response['message'] = 'Your enquiry has been sent successfully!';

    } catch (Exception $e) {
        error_log('Package enquiry error: ' . $e->getMessage());
        $response['message'] = 'Something went wrong. Please try again.';
    }
}

echo json_encode($response);
exit;
