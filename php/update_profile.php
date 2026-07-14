<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
requireUser();

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    $userId = $_SESSION['user_id'];
    
    // Get and sanitize input data
    $fullName = sanitizeInput($_POST['fullName'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $emergencyContact = sanitizeInput($_POST['emergencyContact'] ?? '');
    $emergencyPhone = sanitizeInput($_POST['emergencyPhone'] ?? '');
    
    // Validate input
    if (empty($fullName) || empty($email) || empty($phone)) {
        jsonResponse(['success' => false, 'message' => 'Full name, email, and phone are required']);
    }
    
    // Validate full name
    if (strlen($fullName) < 2) {
        jsonResponse(['success' => false, 'message' => 'Full name must be at least 2 characters long']);
    }
    
    if (!preg_match('/^[a-zA-Z\s]+$/', $fullName)) {
        jsonResponse(['success' => false, 'message' => 'Full name can only contain letters and spaces']);
    }
    
    // Validate email
    if (!validateEmail($email)) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid email address']);
    }
    
    // Validate phone
    if (!validatePhone($phone)) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid phone number']);
    }
    
    // Validate emergency phone if provided
    if ($emergencyPhone && !validatePhone($emergencyPhone)) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid emergency phone number']);
    }
    
    // Check if email is already used by another user
    $existingUser = $db->fetch("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $userId]);
    if ($existingUser) {
        jsonResponse(['success' => false, 'message' => 'Email address is already used by another user']);
    }
    
    // Get current user data
    $currentUser = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
    if (!$currentUser) {
        jsonResponse(['success' => false, 'message' => 'User not found'], 404);
    }
    
    // Prepare update data
    $updateData = [
        'full_name' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'emergency_contact' => $emergencyContact,
        'emergency_phone' => $emergencyPhone
    ];
    
    // Update user profile
    $result = $db->update('users', $updateData, 'id = ?', [$userId]);
    
    if (!$result) {
        jsonResponse(['success' => false, 'message' => 'Failed to update profile'], 500);
    }
    
    // Update session data if name or email changed
    if ($currentUser['full_name'] !== $fullName) {
        $_SESSION['full_name'] = $fullName;
    }
    
    if ($currentUser['email'] !== $email) {
        $_SESSION['email'] = $email;
    }
    
    // Log the profile update
    $logData = [
        'user_id' => $userId,
        'user_type' => 'user',
        'action' => 'update_profile',
        'details' => 'Updated profile information',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
    
    jsonResponse([
        'success' => true,
        'message' => 'Profile updated successfully!',
        'user' => [
            'id' => $userId,
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'emergency_contact' => $emergencyContact,
            'emergency_phone' => $emergencyPhone
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Profile update error: " . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while updating your profile. Please try again.'
    ], 500);
}
?>
