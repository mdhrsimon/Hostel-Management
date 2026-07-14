<?php
// Reset admin user script
// Run this file to recreate the admin user with correct password

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hostel_management';

try {
    // Connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Delete existing admin user
    $deleteSql = "DELETE FROM admins WHERE username = 'admin'";
    $pdo->exec($deleteSql);
    echo "Existing admin user deleted.<br>";
    
    // Hash the password properly
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Insert new admin user
    $sql = "INSERT INTO admins (username, password, full_name, email, phone, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'admin',
        $adminPassword,
        'System Administrator',
        'admin@hostelmgmt.com',
        '+1234567890',
        'active'
    ]);
    
    echo "Admin user created successfully!<br>";
    echo "<br><strong>Login Credentials:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br>You can now login to the admin panel.<br>";
    
    // Verify the user was created
    $verifySql = "SELECT username, full_name, email, status FROM admins WHERE username = 'admin'";
    $stmt = $pdo->prepare($verifySql);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<br><strong>Admin user details:</strong><br>";
        echo "Username: " . $admin['username'] . "<br>";
        echo "Full Name: " . $admin['full_name'] . "<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Status: " . $admin['status'] . "<br>";
    }
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
