<?php
require_once 'php/config.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<h2>❌ Not logged in</h2>";
    echo "<p>Please login first to test booking.</p>";
    echo "<a href='login.html'>Login here</a>";
    exit;
}

echo "<h2>🔍 Booking Debug Information</h2>";
echo "<p><strong>User ID:</strong> " . $_SESSION['user_id'] . "</p>";

// Check rooms in database
try {
    $rooms = $db->fetchAll("SELECT * FROM rooms ORDER BY room_type, room_number");
    
    echo "<h3>📋 Available Rooms in Database:</h3>";
    if (empty($rooms)) {
        echo "<p style='color: red;'>❌ No rooms found in database!</p>";
        echo "<p><a href='setup_rooms_simple.php'>Click here to create sample rooms</a></p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Room Number</th><th>Room Type</th><th>Capacity</th><th>Rent</th><th>Status</th><th>Occupancy</th></tr>";
        foreach ($rooms as $room) {
            $statusColor = $room['status'] === 'available' ? 'green' : 'red';
            echo "<tr>";
            echo "<td>{$room['id']}</td>";
            echo "<td>{$room['room_number']}</td>";
            echo "<td><strong>{$room['room_type']}</strong></td>";
            echo "<td>{$room['capacity']}</td>";
            echo "<td>Rs. {$room['rent_per_month']}</td>";
            echo "<td style='color: {$statusColor}'>{$room['status']}</td>";
            echo "<td>{$room['current_occupancy']}/{$room['capacity']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check existing bookings for this user
    $userBookings = $db->fetchAll("
        SELECT b.*, r.room_number, r.room_type 
        FROM bookings b 
        LEFT JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC
    ", [$_SESSION['user_id']]);
    
    echo "<h3>📅 Your Current Bookings:</h3>";
    if (empty($userBookings)) {
        echo "<p>No bookings found.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Booking ID</th><th>Room</th><th>Type</th><th>Check-in</th><th>Status</th><th>Amount</th></tr>";
        foreach ($userBookings as $booking) {
            echo "<tr>";
            echo "<td>{$booking['id']}</td>";
            echo "<td>{$booking['room_number']}</td>";
            echo "<td>{$booking['room_type']}</td>";
            echo "<td>{$booking['check_in_date']}</td>";
            echo "<td>{$booking['status']}</td>";
            echo "<td>Rs. {$booking['total_amount']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
}

// Test booking form
echo "<h3>🧪 Test Booking Form:</h3>";
echo "<form method='POST' action='php/book_room_type.php' style='border: 1px solid #ccc; padding: 20px; margin: 20px 0;'>";
echo "<p><strong>Room Type:</strong> 
    <select name='roomType'>
        <option value='1-seater'>1-seater</option>
        <option value='2-seater'>2-seater</option>
        <option value='4-seater'>4-seater</option>
        <option value='6-seater'>6-seater</option>
        <option value='8-seater'>8-seater</option>
    </select>
</p>";
echo "<p><strong>Price:</strong> <input type='number' name='price' value='6000' required></p>";
echo "<p><strong>Check-in Date:</strong> <input type='date' name='checkInDate' value='" . date('Y-m-d') . "' required></p>";
echo "<p><button type='submit' style='background: #2d6666; color: white; padding: 10px 20px; border: none; border-radius: 5px;'>Test Booking</button></p>";
echo "</form>";

echo "<h3>🔗 Quick Links:</h3>";
echo "<p>";
echo "<a href='user/dashboard.php' style='margin-right: 20px;'>👤 User Dashboard</a>";
echo "<a href='setup_rooms_simple.php' style='margin-right: 20px;'>🏗️ Setup Rooms</a>";
echo "<a href='login.html' style='margin-right: 20px;'>🔐 Login</a>";
echo "</p>";
?>
