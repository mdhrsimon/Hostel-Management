<?php
// Debug script to check database and admin user
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hostel_management';

echo "<h2>Database Debug Information</h2>";

try {
    // Test database connection
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful<br><br>";
    
    // Check if admins table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($tableCheck->rowCount() > 0) {
        echo "✅ Admins table exists<br><br>";
        
        // Check admin users
        $adminCheck = $pdo->query("SELECT id, username, full_name, email, status FROM admins");
        $admins = $adminCheck->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<strong>Admin users in database:</strong><br>";
        if (empty($admins)) {
            echo "❌ No admin users found<br>";
        } else {
            foreach ($admins as $admin) {
                echo "ID: {$admin['id']}, Username: {$admin['username']}, Name: {$admin['full_name']}, Status: {$admin['status']}<br>";
            }
        }
        echo "<br>";
        
        // Check specific admin user
        $stmt = $pdo->prepare("SELECT username, password, status FROM admins WHERE username = 'admin'");
        $stmt->execute();
        $adminUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($adminUser) {
            echo "✅ Admin user 'admin' found<br>";
            echo "Status: {$adminUser['status']}<br>";
            echo "Password hash length: " . strlen($adminUser['password']) . " characters<br>";
            echo "Password starts with: " . substr($adminUser['password'], 0, 10) . "...<br><br>";
            
            // Test password verification
            $testPassword = 'admin123';
            if (password_verify($testPassword, $adminUser['password'])) {
                echo "✅ Password verification successful for 'admin123'<br>";
            } else {
                echo "❌ Password verification failed for 'admin123'<br>";
                echo "This means the password was not hashed correctly<br>";
            }
        } else {
            echo "❌ Admin user 'admin' not found<br>";
        }
        
    } else {
        echo "❌ Admins table does not exist<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<br><hr><br>";
echo "<strong>Next Steps:</strong><br>";
echo "1. If admin user doesn't exist or password verification fails, run: <a href='reset_admin.php'>reset_admin.php</a><br>";
echo "2. If tables don't exist, run: <a href='setup_database.php'>setup_database.php</a><br>";
?>
