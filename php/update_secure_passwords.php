<?php
// Update passwords to secure ones to avoid browser warnings
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hostel_management';

echo "<h2>🔐 Updating to Secure Passwords</h2>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful<br><br>";
    
    // Secure passwords that won't trigger browser warnings
    $securePasswords = [
        'admin' => 'SecureAdmin2024!',
        'testuser' => 'TestUser2024!',
        'student1' => 'Student2024!',
        'user' => 'RegularUser2024!'
    ];
    
    echo "<strong>🔄 Updating Admin Password:</strong><br>";
    $adminPassword = password_hash($securePasswords['admin'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
    $stmt->execute([$adminPassword]);
    echo "✅ Admin password updated<br><br>";
    
    echo "<strong>🔄 Updating User Passwords:</strong><br>";
    foreach (['testuser', 'student1', 'user'] as $user) {
        if (isset($securePasswords[$user])) {
            $userPassword = password_hash($securePasswords[$user], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
            $stmt->execute([$userPassword, $user]);
            echo "✅ Updated password for: $user<br>";
        }
    }
    
    echo "<br><hr><br>";
    echo "<h3>🎉 Secure Passwords Updated!</h3>";
    echo "<strong>New Login Credentials (No Browser Warnings):</strong><br><br>";
    
    echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<strong>🔑 Admin Login:</strong><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>SecureAdmin2024!</code><br>";
    echo "</div>";
    
    echo "<div style='background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<strong>👤 User Logins:</strong><br>";
    echo "1. Username: <code>testuser</code> | Password: <code>TestUser2024!</code><br>";
    echo "2. Username: <code>student1</code> | Password: <code>Student2024!</code><br>";
    echo "3. Username: <code>user</code> | Password: <code>RegularUser2024!</code><br>";
    echo "</div>";
    
    echo "<br><strong>📋 Benefits:</strong><br>";
    echo "✅ No more browser security warnings<br>";
    echo "✅ Stronger password security<br>";
    echo "✅ Professional development setup<br>";
    echo "<br><a href='../index.html' style='color: #3498db;'>← Go back to login page</a><br>";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}
?>
