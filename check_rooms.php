<?php
require_once 'php/config.php';

try {
    // Check if rooms table exists and has data
    $rooms = $db->fetchAll("SELECT * FROM rooms LIMIT 10");
    
    echo "<h2>Current Rooms in Database:</h2>";
    if (empty($rooms)) {
        echo "<p style='color: red;'>❌ No rooms found in database!</p>";
        echo "<p>This is why booking is failing. We need to add rooms to the database.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Room Number</th><th>Type</th><th>Capacity</th><th>Rent</th><th>Status</th><th>Occupancy</th></tr>";
        foreach ($rooms as $room) {
            echo "<tr>";
            echo "<td>{$room['id']}</td>";
            echo "<td>{$room['room_number']}</td>";
            echo "<td>{$room['room_type']}</td>";
            echo "<td>{$room['capacity']}</td>";
            echo "<td>Rs. {$room['rent_per_month']}</td>";
            echo "<td>{$room['status']}</td>";
            echo "<td>{$room['current_occupancy']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Also check table structure
    echo "<h3>Rooms Table Structure:</h3>";
    $columns = $db->fetchAll("DESCRIBE rooms");
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
