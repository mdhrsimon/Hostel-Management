<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    // Get and sanitize input data
    $fullName = sanitizeInput($_POST['fullName'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    
    // Validate input
    if (empty($fullName) || empty($email) || empty($phone) || empty($username) || empty($password) || empty($confirmPassword)) {
        jsonResponse(['success' => false, 'message' => 'All fields are required']);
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
    
    // Validate username
    if (strlen($username) < 3) {
        jsonResponse(['success' => false, 'message' => 'Username must be at least 3 characters long']);
    }
    
    if (strlen($username) > 50) {
        jsonResponse(['success' => false, 'message' => 'Username must be less than 50 characters']);
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        jsonResponse(['success' => false, 'message' => 'Username can only contain letters, numbers, and underscores']);
    }
    
    // Validate password
    if (strlen($password) < 6) {
        jsonResponse(['success' => false, 'message' => 'Password must be at least 6 characters long']);
    }
    
    if (strlen($password) > 255) {
        jsonResponse(['success' => false, 'message' => 'Password is too long']);
    }
    
    // Check if passwords match
    if ($password !== $confirmPassword) {
        jsonResponse(['success' => false, 'message' => 'Passwords do not match']);
    }
    
    // Check password strength (optional)
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        // Uncomment if you want to enforce strong passwords
        // jsonResponse(['success' => false, 'message' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number']);
    }
    
    // Check if username already exists
    $existingUser = $db->fetch("SELECT id FROM users WHERE username = ? LIMIT 1", [$username]);
    if ($existingUser) {
        jsonResponse(['success' => false, 'message' => 'Username already exists. Please choose a different username.']);
    }
    
    // Check if email already exists
    $existingEmail = $db->fetch("SELECT id FROM users WHERE email = ? LIMIT 1", [$email]);
    if ($existingEmail) {
        jsonResponse(['success' => false, 'message' => 'Email address already registered. Please use a different email.']);
    }
    
    // Hash password
    $hashedPassword = hashPassword($password);
    
    // Prepare user data
    $userData = [
        'username' => $username,
        'password' => $hashedPassword,
        'full_name' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'status' => 'active'
    ];
    
    // Insert user into database
    $userId = $db->insert('users', $userData);
    
    if (!$userId) {
        jsonResponse(['success' => false, 'message' => 'Registration failed. Please try again.'], 500);
    }
    
    // Log successful registration (optional)
    $logData = [
        'user_id' => $userId,
        'user_type' => 'user',
        'action' => 'register',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
    
    // Send welcome email (optional - you can implement this)
    // sendWelcomeEmail($email, $fullName);
    
    // Return success response
    jsonResponse([
        'success' => true,
        'message' => 'Registration successful! You can now login with your credentials.',
        'user' => [
            'id' => $userId,
            'username' => $username,
            'full_name' => $fullName,
            'email' => $email
        ]
    ]);
    
} catch (Exception $e) {
    // Log error (in production, don't expose detailed error messages)
    error_log("Registration error: " . $e->getMessage());
    
    jsonResponse([
        'success' => false,
        'message' => 'An error occurred during registration. Please try again.'
    ], 500);
}

// Optional: Function to send welcome email
function sendWelcomeEmail($email, $fullName) {
    // Implement email sending logic here
    // You can use PHPMailer or similar library
    
    $subject = "Welcome to " . APP_NAME;
    $message = "Dear {$fullName},\n\n";
    $message .= "Welcome to " . APP_NAME . "!\n\n";
    $message .= "Your account has been successfully created. You can now login and start using our hostel management system.\n\n";
    $message .= "If you have any questions, please don't hesitate to contact us.\n\n";
    $message .= "Best regards,\n";
    $message .= APP_NAME . " Team";
    
    $headers = "From: noreply@hostelmgmt.com\r\n";
    $headers .= "Reply-To: support@hostelmgmt.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Uncomment to send email
    // mail($email, $subject, $message, $headers);
}
?>
