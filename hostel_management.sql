-- =============================================
-- Hostel Management System Database
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS `hostel_management` CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `hostel_management`;

-- =============================================
-- Table: admins
-- =============================================
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `phone` VARCHAR(20),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `status` ENUM('active', 'inactive') DEFAULT 'active'
);

-- =============================================
-- Table: users
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT,
    `emergency_contact` VARCHAR(100),
    `emergency_phone` VARCHAR(20),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active'
);

-- =============================================
-- Table: rooms
-- =============================================
CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `room_number` VARCHAR(20) UNIQUE NOT NULL,
    `room_type` ENUM('single', 'double', 'triple', 'quad') NOT NULL,
    `capacity` INT NOT NULL,
    `current_occupancy` INT DEFAULT 0,
    `rent_per_month` DECIMAL(10,2) NOT NULL,
    `floor` INT NOT NULL,
    `amenities` TEXT,
    `status` ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Table: bookings
-- =============================================
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `check_in_date` DATE NOT NULL,
    `check_out_date` DATE,
    `booking_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending',
    `total_amount` DECIMAL(10,2),
    `payment_status` ENUM('pending', 'partial', 'paid', 'refunded') DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
);

-- =============================================
-- Table: payments
-- =============================================
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_method` ENUM('cash', 'card', 'bank_transfer', 'online') NOT NULL,
    `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `transaction_id` VARCHAR(100),
    `status` ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- =============================================
-- Table: maintenance
-- =============================================
CREATE TABLE IF NOT EXISTS `maintenance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT NOT NULL,
    `issue_type` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `priority` ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    `status` ENUM('reported', 'in_progress', 'completed', 'cancelled') DEFAULT 'reported',
    `reported_by` INT,
    `assigned_to` VARCHAR(100),
    `reported_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `completed_date` TIMESTAMP NULL,
    `cost` DECIMAL(10,2) DEFAULT 0,
    `notes` TEXT,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`reported_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- =============================================
-- Insert Default Data
-- =============================================

-- Insert default admin (password: admin123)
INSERT IGNORE INTO `admins` (`username`, `password`, `full_name`, `email`, `phone`) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@hostelmgmt.com', '+1234567890');

-- Insert sample rooms
INSERT IGNORE INTO `rooms` (`room_number`, `room_type`, `capacity`, `rent_per_month`, `floor`, `amenities`) VALUES
('R101', 'single', 1, 500.00, 1, 'AC, WiFi, Study Table'),
('R102', 'double', 2, 400.00, 1, 'AC, WiFi, Study Table'),
('R103', 'double', 2, 400.00, 1, 'AC, WiFi, Study Table'),
('R201', 'triple', 3, 350.00, 2, 'AC, WiFi, Study Table'),
('R202', 'triple', 3, 350.00, 2, 'AC, WiFi, Study Table'),
('R203', 'quad', 4, 300.00, 2, 'AC, WiFi, Study Table'),
('R301', 'single', 1, 550.00, 3, 'AC, WiFi, Study Table, Balcony'),
('R302', 'double', 2, 450.00, 3, 'AC, WiFi, Study Table, Balcony'),
('R303', 'triple', 3, 400.00, 3, 'AC, WiFi, Study Table'),
('R304', 'quad', 4, 350.00, 3, 'AC, WiFi, Study Table');

-- =============================================
-- Create Indexes for Better Performance
-- =============================================

-- Indexes for users table
CREATE INDEX idx_users_email ON `users`(`email`);
CREATE INDEX idx_users_username ON `users`(`username`);
CREATE INDEX idx_users_status ON `users`(`status`);

-- Indexes for rooms table
CREATE INDEX idx_rooms_status ON `rooms`(`status`);
CREATE INDEX idx_rooms_type ON `rooms`(`room_type`);
CREATE INDEX idx_rooms_floor ON `rooms`(`floor`);

-- Indexes for bookings table
CREATE INDEX idx_bookings_user_id ON `bookings`(`user_id`);
CREATE INDEX idx_bookings_room_id ON `bookings`(`room_id`);
CREATE INDEX idx_bookings_status ON `bookings`(`status`);
CREATE INDEX idx_bookings_dates ON `bookings`(`check_in_date`, `check_out_date`);

-- Indexes for payments table
CREATE INDEX idx_payments_booking_id ON `payments`(`booking_id`);
CREATE INDEX idx_payments_user_id ON `payments`(`user_id`);
CREATE INDEX idx_payments_status ON `payments`(`status`);
CREATE INDEX idx_payments_date ON `payments`(`payment_date`);

-- Indexes for maintenance table
CREATE INDEX idx_maintenance_room_id ON `maintenance`(`room_id`);
CREATE INDEX idx_maintenance_status ON `maintenance`(`status`);
CREATE INDEX idx_maintenance_priority ON `maintenance`(`priority`);

-- =============================================
-- Views for Common Queries
-- =============================================

-- View: Available rooms with details
CREATE OR REPLACE VIEW `available_rooms` AS
SELECT 
    r.id,
    r.room_number,
    r.room_type,
    r.capacity,
    r.current_occupancy,
    r.rent_per_month,
    r.floor,
    r.amenities,
    (r.capacity - r.current_occupancy) AS available_spots
FROM `rooms` r
WHERE r.status = 'available' AND r.current_occupancy < r.capacity;

-- View: Current bookings with user and room details
CREATE OR REPLACE VIEW `current_bookings` AS
SELECT 
    b.id AS booking_id,
    b.check_in_date,
    b.check_out_date,
    b.status AS booking_status,
    b.total_amount,
    b.payment_status,
    u.full_name AS user_name,
    u.email AS user_email,
    u.phone AS user_phone,
    r.room_number,
    r.room_type,
    r.floor
FROM `bookings` b
JOIN `users` u ON b.user_id = u.id
JOIN `rooms` r ON b.room_id = r.id
WHERE b.status IN ('confirmed', 'checked_in');

-- View: Payment summary
CREATE OR REPLACE VIEW `payment_summary` AS
SELECT 
    p.id AS payment_id,
    p.amount,
    p.payment_method,
    p.payment_date,
    p.status AS payment_status,
    u.full_name AS user_name,
    r.room_number,
    b.check_in_date,
    b.check_out_date
FROM `payments` p
JOIN `bookings` b ON p.booking_id = b.id
JOIN `users` u ON p.user_id = u.id
JOIN `rooms` r ON b.room_id = r.id;

-- =============================================
-- End of SQL File
-- =============================================
