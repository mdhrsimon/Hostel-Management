<?php
// Complete login fix script for both Admin and User accounts
// This will reset admin and create test users with proper password hashing

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hostel_management';

echo "<h2>🔧 Fixing Login Issues for Admin and Users</h2>";

try {
    // Connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful<br><br>";
    
    // 1. Fix Admin User
    echo "<strong>1. 👨‍💼 Fixing Admin User:</strong><br>";
    
    // Delete existing admin users
    $pdo->exec("DELETE FROM admins WHERE username IN ('admin', 'administrator')");
    echo "- 🗑️ Deleted existing admin users<br>";
    
    // Create new admin with proper password hash
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (username, password, full_name, email, phone, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute(['admin', $adminPassword, 'System Administrator', 'admin@hostelmgmt.com', '+1234567890', 'active']);
    echo "- ➕ Created new admin user<br>";
    
    // Verify admin password
    $stmt = $pdo->prepare("SELECT username, password, status FROM admins WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    if ($admin && password_verify('admin123', $admin['password'])) {
        echo "✅ Admin user verified: {$admin['username']} (Status: {$admin['status']})<br>";
        echo "✅ Admin password verification successful<br><br>";
    } else {
        echo "❌ Admin password verification failed<br><br>";
    }
    
    // 2. Fix/Create Test Users
    echo "<strong>2. 👥 Creating Test Users:</strong><br>";
    
    // Delete existing test users
    $pdo->exec("DELETE FROM users WHERE username IN ('testuser', 'student1', 'john', 'user')");
    echo "- 🗑️ Deleted existing test users<br>";
    
    // Create multiple test users
    $testUsers = [
        ['testuser', 'test123', 'Test User', 'test@example.com', '+1234567891'],
        ['student1', 'student123', 'John Doe', 'john@student.com', '+1234567892'],
        ['user', 'user123', 'Regular User', 'user@example.com', '+1234567893']
    ];
    
    foreach ($testUsers as $userData) {
        $userPassword = password_hash($userData[1], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userData[0], // username
            $userPassword, // hashed password
            $userData[2], // full name
            $userData[3], // email
            $userData[4], // phone
            'Test Address', // address
            'active' // status
        ]);
        echo "- ➕ Created user: {$userData[0]}<br>";
    }
    
    // 3. Verify all users
    echo "<br><strong>3. 🔍 Verifying User Accounts:</strong><br>";
    
    foreach ($testUsers as $userData) {
        $stmt = $pdo->prepare("SELECT username, password, status FROM users WHERE username = ?");
        $stmt->execute([$userData[0]]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($userData[1], $user['password'])) {
            echo "✅ User {$userData[0]} verified (Password: {$userData[1]})<br>";
        } else {
            echo "❌ User {$userData[0]} verification failed<br>";
        }
    }
    
    // 4. Test database queries (same as login.php uses)
    echo "<br><strong>4. 🧪 Testing Login Queries:</strong><br>";
    
    // Test admin query
    $sql = "SELECT id, username, password, full_name, email, status FROM admins WHERE username = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['admin']);
    $adminTest = $stmt->fetch();
    
    if ($adminTest) {
        echo "✅ Admin query test successful<br>";
    } else {
        echo "❌ Admin query test failed<br>";
    }
    
    // Test user query
    $sql = "SELECT id, username, password, full_name, email, status FROM users WHERE username = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['testuser']);
    $userTest = $stmt->fetch();
    
    if ($userTest) {
        echo "✅ User query test successful<br>";
    } else {
        echo "❌ User query test failed<br>";
    }
    
    echo "<br><hr><br>";
    echo "<h3>🎉 Login Fix Complete!</h3>";
    echo "<strong>You can now login with these accounts:</strong><br><br>";
    
    echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<strong>🔑 Admin Login:</strong><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>admin123</code><br>";
    echo "</div>";
    
    echo "<div style='background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<strong>👤 User Logins:</strong><br>";
    echo "1. Username: <code>testuser</code> | Password: <code>test123</code><br>";
    echo "2. Username: <code>student1</code> | Password: <code>student123</code><br>";
    echo "3. Username: <code>user</code> | Password: <code>user123</code><br>";
    echo "</div>";
    
    echo "<br><strong>📋 Next Steps:</strong><br>";
    echo "1. <a href='../index.html' style='color: #3498db;'>← Go back to login page</a><br>";
    echo "2. Try logging in with any of the accounts above<br>";
    echo "3. Admin will redirect to admin/dashboard.php<br>";
    echo "4. Users will redirect to user/dashboard.php<br>";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    echo "<br><strong>🔧 Troubleshooting:</strong><br>";
    echo "1. Make sure XAMPP MySQL is running<br>";
    echo "2. Check if database 'hostel_management' exists<br>";
    echo "3. Run <a href='setup_database.php'>setup_database.php</a> first if needed<br>";
    echo "4. Verify MySQL is accessible at localhost:3306<br>";
}
?>
