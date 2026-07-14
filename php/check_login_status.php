<?php
require_once 'config.php';

// Return login status as JSON
$response = [
    'logged_in' => false,
    'user_type' => null,
    'username' => null,
    'full_name' => null
];

if (isLoggedIn()) {
    $response['logged_in'] = true;
    $response['user_type'] = $_SESSION['user_type'];
    $response['username'] = $_SESSION['username'];
    $response['full_name'] = $_SESSION['full_name'];
}

header('Content-Type: application/json');
echo json_encode($response);
?>
