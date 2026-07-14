<?php
require_once 'php/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_rooms'])) {
    try {
        // Sample rooms data
        $rooms = [
            // 1-seater rooms
            ['room_number' => '101', 'room_type' => '1-seater', 'capacity' => 1, 'rent_per_month' => 12000, 'floor' => 1, 'amenities' => 'Private room, Study desk, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '102', 'room_type' => '1-seater', 'capacity' => 1, 'rent_per_month' => 12000, 'floor' => 1, 'amenities' => 'Private room, Study desk, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '103', 'room_type' => '1-seater', 'capacity' => 1, 'rent_per_month' => 12000, 'floor' => 1, 'amenities' => 'Private room, Study desk, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            
            // 2-seater rooms
            ['room_number' => '201', 'room_type' => '2-seater', 'capacity' => 2, 'rent_per_month' => 6000, 'floor' => 2, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '202', 'room_type' => '2-seater', 'capacity' => 2, 'rent_per_month' => 6000, 'floor' => 2, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '203', 'room_type' => '2-seater', 'capacity' => 2, 'rent_per_month' => 6000, 'floor' => 2, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            
            // 4-seater rooms
            ['room_number' => '301', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '302', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            
            // 6-seater rooms
            ['room_number' => '401', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '402', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            
            // 8-seater rooms
            ['room_number' => '501', 'room_type' => '8-seater', 'capacity' => 8, 'rent_per_month' => 3500, 'floor' => 5, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
            ['room_number' => '502', 'room_type' => '8-seater', 'capacity' => 8, 'rent_per_month' => 3500, 'floor' => 5, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ];
        
        // Clear existing rooms first
        $db->query("DELETE FROM rooms");
        
        // Insert rooms
        $insertedCount = 0;
        foreach ($rooms as $room) {
            $result = $db->insert('rooms', $room);
            if ($result) {
                $insertedCount++;
            }
        }
        
        $message = "✅ Successfully created {$insertedCount} rooms!";
        
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}

// Get current rooms
try {
    $currentRooms = $db->fetchAll("SELECT * FROM rooms ORDER BY room_number");
} catch (Exception $e) {
    $currentRooms = [];
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Rooms - Mamaghar Girls Hostel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .btn { padding: 10px 20px; background: #2d6666; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #1a4d4d; }
        .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f8f9fa; }
        .room-type { font-weight: bold; color: #2d6666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏠 Mamaghar Girls Hostel - Room Management</h1>
        
        <?php if (isset($message)): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message error">❌ Database Error: <?php echo $error; ?></div>
        <?php endif; ?>
        
        <div style="margin: 20px 0;">
            <form method="POST">
                <button type="submit" name="add_rooms" class="btn">
                    🏗️ Create Sample Rooms
                </button>
            </form>
            <p><small>This will create 12 sample rooms (1-seater, 2-seater, 4-seater, 6-seater, 8-seater)</small></p>
        </div>
        
        <h2>📋 Current Rooms (<?php echo count($currentRooms); ?> rooms)</h2>
        
        <?php if (empty($currentRooms)): ?>
            <div class="message error">
                ❌ No rooms found! This is why booking is failing.<br>
                Click "Create Sample Rooms" above to add rooms to the database.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Room #</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Rent/Month</th>
                        <th>Floor</th>
                        <th>Status</th>
                        <th>Occupancy</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($currentRooms as $room): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                            <td class="room-type"><?php echo htmlspecialchars($room['room_type']); ?></td>
                            <td><?php echo $room['capacity']; ?> person(s)</td>
                            <td>Rs. <?php echo number_format($room['rent_per_month']); ?></td>
                            <td>Floor <?php echo $room['floor']; ?></td>
                            <td>
                                <span style="color: <?php echo $room['status'] === 'available' ? 'green' : 'red'; ?>">
                                    <?php echo ucfirst($room['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $room['current_occupancy']; ?>/<?php echo $room['capacity']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #e9ecef; border-radius: 5px;">
            <h3>🔗 Quick Links</h3>
            <a href="user/dashboard.php" style="color: #2d6666; text-decoration: none; margin-right: 20px;">👤 User Dashboard</a>
            <a href="admin/dashboard.php" style="color: #2d6666; text-decoration: none; margin-right: 20px;">🔧 Admin Dashboard</a>
            <a href="login.html" style="color: #2d6666; text-decoration: none;">🔐 Login</a>
        </div>
    </div>
</body>
</html>
