<?php
// Database connection test script
echo "<h2>Database Connection Test</h2>";

$host = 'localhost';
$username = 'root';
$password = '';

echo "<strong>Testing MySQL Connection...</strong><br><br>";

// Test 1: Basic MySQL connection (without database)
echo "1. Testing basic MySQL connection...<br>";
try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ MySQL connection successful<br><br>";
    
    // Test 2: Check if database exists
    echo "2. Checking if 'hostel_management' database exists...<br>";
    $stmt = $pdo->query("SHOW DATABASES LIKE 'hostel_management'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Database 'hostel_management' exists<br><br>";
        
        // Test 3: Connect to specific database
        echo "3. Testing connection to hostel_management database...<br>";
        try {
            $pdo = new PDO("mysql:host=$host;dbname=hostel_management;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✅ Connected to hostel_management database<br><br>";
            
            // Test 4: Check tables
            echo "4. Checking database tables...<br>";
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (empty($tables)) {
                echo "❌ No tables found in database<br>";
                echo "<strong>Action needed:</strong> Run setup_database.php to create tables<br>";
            } else {
                echo "✅ Found tables: " . implode(', ', $tables) . "<br>";
                
                // Test 5: Check admin table
                if (in_array('admins', $tables)) {
                    echo "<br>5. Checking admins table...<br>";
                    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
                    $count = $stmt->fetchColumn();
                    echo "Admin users count: $count<br>";
                    
                    if ($count > 0) {
                        $stmt = $pdo->query("SELECT username, status FROM admins");
                        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($admins as $admin) {
                            echo "- {$admin['username']} (Status: {$admin['status']})<br>";
                        }
                    }
                }
            }
            
        } catch (PDOException $e) {
            echo "❌ Failed to connect to hostel_management database<br>";
            echo "Error: " . $e->getMessage() . "<br>";
        }
        
    } else {
        echo "❌ Database 'hostel_management' does not exist<br>";
        echo "<strong>Action needed:</strong> Run setup_database.php to create database<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ MySQL connection failed<br>";
    echo "Error: " . $e->getMessage() . "<br><br>";
    
    echo "<strong>Common solutions:</strong><br>";
    echo "1. Make sure XAMPP is running<br>";
    echo "2. Start Apache and MySQL in XAMPP Control Panel<br>";
    echo "3. Check if MySQL is running on port 3306<br>";
    echo "4. Verify MySQL credentials (usually root with no password)<br>";
}

echo "<br><hr><br>";
echo "<strong>XAMPP Status Check:</strong><br>";
echo "- Apache should be running on port 80<br>";
echo "- MySQL should be running on port 3306<br>";
echo "- Access phpMyAdmin at: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>";

echo "<br><strong>Next Steps:</strong><br>";
echo "1. If MySQL connection failed: Start XAMPP MySQL service<br>";
echo "2. If database doesn't exist: <a href='setup_database.php'>Run setup_database.php</a><br>";
echo "3. If tables don't exist: <a href='setup_database.php'>Run setup_database.php</a><br>";
echo "4. After setup: <a href='fix_login.php'>Run fix_login.php</a><br>";
?>
