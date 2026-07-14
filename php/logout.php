<?php
require_once 'config.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Log the logout action (optional)
    $logData = [
        'user_id' => $_SESSION['user_id'],
        'user_type' => $_SESSION['user_type'],
        'action' => 'logout',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
}

// Destroy session and redirect
logout();
?>
