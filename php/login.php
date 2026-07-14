<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    // Get and sanitize input data
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = trim($_POST['userType'] ?? '');

    // Validate input
    if (empty($username) || empty($password) || empty($userType)) {
        jsonResponse(['success' => false, 'message' => 'All fields are required']);
    }

    if (!in_array($userType, ['admin', 'user'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid user type']);
    }

    // Basic validation - allow any length for existing users
    if (strlen($username) < 1) {
        jsonResponse(['success' => false, 'message' => 'Please enter a username']);
    }

    if (strlen($password) < 1) {
        jsonResponse(['success' => false, 'message' => 'Please enter a password']);
    }
    
    // Determine table based on user type
    $table = ($userType === 'admin') ? 'admins' : 'users';

    // Query user from database with error handling
    $sql = "SELECT id, username, password, full_name, email, status FROM {$table} WHERE username = ? LIMIT 1";

    try {
        $user = $db->fetch($sql, [$username]);
    } catch (Exception $e) {
        error_log("Database query error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'Database error occurred']);
    }

    if (!$user) {
        // Log failed login attempt
        error_log("Login failed - User not found: {$username} in {$table} table");
        jsonResponse(['success' => false, 'message' => 'Invalid username or password']);
    }

    // Check if user account is active
    if (isset($user['status']) && $user['status'] !== 'active') {
        $statusMessage = ($user['status'] === 'inactive') ? 'Account is inactive' : 'Account is suspended';
        jsonResponse(['success' => false, 'message' => $statusMessage]);
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        // Log failed password verification
        error_log("Login failed - Invalid password for user: {$username}");
        jsonResponse(['success' => false, 'message' => 'Invalid username or password']);
    }
    
    // Password is correct, create session
    session_regenerate_id(true); // Prevent session fixation

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['user_type'] = $userType;
    $_SESSION['login_time'] = time();

    // Log successful login
    error_log("Successful login: {$username} as {$userType}");

    // Update last login time (with error handling)
    try {
        $updateSql = "UPDATE {$table} SET updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $db->query($updateSql, [$user['id']]);
    } catch (Exception $e) {
        error_log("Failed to update last login time: " . $e->getMessage());
        // Don't fail the login for this
    }

    // Return success response
    jsonResponse([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'user_type' => $userType
        ],
        'redirect_url' => ($userType === 'admin') ? 'admin/dashboard.php' : 'user/dashboard.php'
    ]);
    
} catch (Exception $e) {
    // Log detailed error for debugging
    error_log("Login error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());

    jsonResponse([
        'success' => false,
        'message' => 'An error occurred during login. Please try again.',
        'debug' => $e->getMessage() // Remove this in production
    ], 500);
}
?>
