<?php
require_once 'php/config.php';

try {
    // Clear existing rooms
    $db->query("DELETE FROM rooms");
    
    // Add sample rooms
    $rooms = [
        ['room_number' => '101', 'room_type' => '1-seater', 'capacity' => 1, 'rent_per_month' => 12000, 'floor' => 1, 'amenities' => 'Private room, Study desk, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '201', 'room_type' => '2-seater', 'capacity' => 2, 'rent_per_month' => 6000, 'floor' => 2, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '301', 'room_type' => '4-seater', 'capacity' => 4, 'rent_per_month' => 4500, 'floor' => 3, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '401', 'room_type' => '6-seater', 'capacity' => 6, 'rent_per_month' => 4000, 'floor' => 4, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
        ['room_number' => '501', 'room_type' => '8-seater', 'capacity' => 8, 'rent_per_month' => 3500, 'floor' => 5, 'amenities' => 'Shared room, Bunk beds, Wi-Fi, Shared bathroom', 'status' => 'available', 'current_occupancy' => 0],
    ];
    
    foreach ($rooms as $room) {
        $db->insert('rooms', $room);
    }
    
    echo "✅ Rooms created successfully!";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
