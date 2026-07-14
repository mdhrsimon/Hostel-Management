<?php
// Create test user for login testing
require_once 'config.php';

try {
    // Create test user
    $testUsername = 'testuser';
    $testPassword = 'password123';
    $hashedPassword = password_hash($testPassword, PASSWORD_DEFAULT);
    
    // Check if user already exists
    $existingUser = $db->fetch("SELECT id FROM users WHERE username = ?", [$testUsername]);
    
    if ($existingUser) {
        echo "Test user already exists!<br>";
    } else {
        // Insert test user
        $userData = [
            'username' => $testUsername,
            'password' => $hashedPassword,
            'full_name' => 'Test User',
            'email' => 'testuser@example.com',
            'phone' => '+1234567890',
            'address' => '123 Test Street',
            'emergency_contact' => 'Emergency Contact',
            'emergency_phone' => '+0987654321'
        ];
        
        $userId = $db->insert('users', $userData);
        echo "Test user created successfully!<br>";
        echo "User ID: " . $userId . "<br>";
    }
    
    // Also fix admin password if needed
    $adminUsername = 'admin';
    $adminPassword = 'admin123';
    $hashedAdminPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
    
    // Check if admin exists
    $existingAdmin = $db->fetch("SELECT id FROM admins WHERE username = ?", [$adminUsername]);
    
    if ($existingAdmin) {
        // Update admin password to properly hashed version
        $db->update('admins', 
            ['password' => $hashedAdminPassword], 
            'username = ?', 
            [$adminUsername]
        );
        echo "Admin password updated with proper hash!<br>";
    } else {
        // Create admin
        $adminData = [
            'username' => $adminUsername,
            'password' => $hashedAdminPassword,
            'full_name' => 'System Administrator',
            'email' => 'admin@hostelmgmt.com',
            'phone' => '+1234567890'
        ];
        
        $adminId = $db->insert('admins', $adminData);
        echo "Admin user created successfully!<br>";
        echo "Admin ID: " . $adminId . "<br>";
    }
    
    echo "<br><strong>Login Credentials:</strong><br>";
    echo "<strong>Test User:</strong><br>";
    echo "Username: testuser<br>";
    echo "Password: password123<br><br>";
    
    echo "<strong>Admin User:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
