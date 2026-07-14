<?php
require_once 'config.php';

try {
    // Clear existing rooms (optional - remove this if you want to keep existing rooms)
    $db->query("DELETE FROM rooms");
    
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
        ['room_number' => '204', 'room_type' => '2-seater', 'capacity' => 2, 'rent_per_month' => 6000, 'floor' => 2, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        
        // 4-seater rooms
        ['room_number' => '301', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '302', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '303', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        
        // 6-seater rooms
        ['room_number' => '401', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '402', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '403', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        
        // 8-seater rooms
        ['room_number' => '501', 'room_type' => '8-seater', 'capacity' => 8, 'rent_per_month' => 3500, 'floor' => 5, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '502', 'room_type' => '8-seater', 'capacity' => 8, 'rent_per_month' => 3500, 'floor' => 5, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
    ];
    
    // Insert rooms into database
    $insertedCount = 0;
    foreach ($rooms as $room) {
        $result = $db->insert('rooms', $room);
        if ($result) {
            $insertedCount++;
        }
    }
    
    echo "✅ Successfully created {$insertedCount} rooms!\n\n";
    
    // Display created rooms
    echo "📋 Created Rooms:\n";
    echo "================\n";
    foreach ($rooms as $room) {
        echo "Room {$room['room_number']} - {$room['room_type']} - Rs. {$room['rent_per_month']}/month\n";
    }
    
    echo "\n🎉 Room setup complete! You can now book rooms.\n";
    
} catch (Exception $e) {
    echo "❌ Error setting up rooms: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>
