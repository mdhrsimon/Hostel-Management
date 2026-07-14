<?php
// Database setup script
// Run this file once to create the database and tables

// Helper function for password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hostel_management';

try {
    // Connect to MySQL server (without database)
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "Database '$database' created successfully or already exists.<br>";
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create admins table
    $sql = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        status ENUM('active', 'inactive') DEFAULT 'active'
    )";
    $pdo->exec($sql);
    echo "Admins table created successfully.<br>";
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20) NOT NULL,
        address TEXT,
        emergency_contact VARCHAR(100),
        emergency_phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        status ENUM('active', 'inactive', 'suspended') DEFAULT 'active'
    )";
    $pdo->exec($sql);
    echo "Users table created successfully.<br>";
    
    // Create rooms table
    $sql = "CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_number VARCHAR(20) UNIQUE NOT NULL,
        room_type ENUM('single', 'double', 'triple', 'quad') NOT NULL,
        capacity INT NOT NULL,
        current_occupancy INT DEFAULT 0,
        rent_per_month DECIMAL(10,2) NOT NULL,
        floor INT NOT NULL,
        amenities TEXT,
        status ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Rooms table created successfully.<br>";
    
    // Create bookings table
    $sql = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        room_id INT NOT NULL,
        check_in_date DATE NOT NULL,
        check_out_date DATE,
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending',
        total_amount DECIMAL(10,2),
        payment_status ENUM('pending', 'partial', 'paid', 'refunded') DEFAULT 'pending',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "Bookings table created successfully.<br>";
    
    // Create payments table
    $sql = "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        user_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_method ENUM('cash', 'card', 'bank_transfer', 'online') NOT NULL,
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        transaction_id VARCHAR(100),
        status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "Payments table created successfully.<br>";
    
    // Create maintenance table
    $sql = "CREATE TABLE IF NOT EXISTS maintenance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_id INT NOT NULL,
        issue_type VARCHAR(100) NOT NULL,
        description TEXT NOT NULL,
        priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
        status ENUM('reported', 'in_progress', 'completed', 'cancelled') DEFAULT 'reported',
        reported_by INT,
        assigned_to VARCHAR(100),
        reported_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        completed_date TIMESTAMP NULL,
        cost DECIMAL(10,2) DEFAULT 0,
        notes TEXT,
        FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
        FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql);
    echo "Maintenance table created successfully.<br>";
    
    // Insert default admin
    $adminPassword = 'admin123';
    $sql = "INSERT IGNORE INTO admins (username, password, full_name, email, phone) 
            VALUES ('admin', ?, 'System Administrator', 'admin@hostelmgmt.com', '+1234567890')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$adminPassword]);
    echo "Default admin user created (username: admin, password: admin123).<br>";
    
    // Insert sample rooms
    $rooms = [
        ['R101', 'single', 1, 500.00, 1, 'AC, WiFi, Study Table'],
        ['R102', 'double', 2, 400.00, 1, 'AC, WiFi, Study Table'],
        ['R103', 'double', 2, 400.00, 1, 'AC, WiFi, Study Table'],
        ['R201', 'triple', 3, 350.00, 2, 'AC, WiFi, Study Table'],
        ['R202', 'triple', 3, 350.00, 2, 'AC, WiFi, Study Table'],
        ['R203', 'quad', 4, 300.00, 2, 'AC, WiFi, Study Table'],
        ['R301', 'single', 1, 550.00, 3, 'AC, WiFi, Study Table, Balcony'],
        ['R302', 'double', 2, 450.00, 3, 'AC, WiFi, Study Table, Balcony'],
        ['R303', 'triple', 3, 400.00, 3, 'AC, WiFi, Study Table'],
        ['R304', 'quad', 4, 350.00, 3, 'AC, WiFi, Study Table']
    ];
    
    $sql = "INSERT IGNORE INTO rooms (room_number, room_type, capacity, rent_per_month, floor, amenities) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    foreach ($rooms as $room) {
        $stmt->execute($room);
    }
    echo "Sample rooms inserted successfully.<br>";
    
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "<br>You can now use the hostel management system with the following credentials:<br>";
    echo "<strong>Admin Login:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

?>
