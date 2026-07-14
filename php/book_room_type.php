<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please login to book a room'], 401);
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    // Get and sanitize input data
    $roomType = trim($_POST['roomType'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $checkInDate = trim($_POST['checkInDate'] ?? '');
    $userId = $_SESSION['user_id'];

    // Validate input
    if (empty($roomType) || empty($checkInDate) || $price <= 0) {
        jsonResponse(['success' => false, 'message' => 'Room type, price, and check-in date are required']);
    }

    // Validate check-in date
    $checkInDateTime = DateTime::createFromFormat('Y-m-d', $checkInDate);
    if (!$checkInDateTime || $checkInDateTime < new DateTime('today')) {
        jsonResponse(['success' => false, 'message' => 'Check-in date must be today or in the future']);
    }

    // Check if user already has an active booking
    $existingBooking = $db->fetch("
        SELECT COUNT(*) as count 
        FROM bookings 
        WHERE user_id = ? 
        AND status IN ('pending', 'confirmed', 'checked_in')
    ", [$userId]);

    if ($existingBooking['count'] > 0) {
        jsonResponse(['success' => false, 'message' => 'You already have an active booking. Please cancel it first before making a new booking.']);
    }

    // Find an available room of the requested type
    $availableRoom = $db->fetch("
        SELECT r.* 
        FROM rooms r 
        WHERE r.room_type = ? 
        AND r.status = 'available' 
        AND r.current_occupancy < r.capacity
        ORDER BY r.id ASC
        LIMIT 1
    ", [$roomType]);

    if (!$availableRoom) {
        jsonResponse(['success' => false, 'message' => 'No available rooms of this type. Please try a different room type or contact us.']);
    }

    // Create booking
    $bookingData = [
        'user_id' => $userId,
        'room_id' => $availableRoom['id'],
        'check_in_date' => $checkInDate,
        'check_out_date' => null, // Open-ended booking
        'total_amount' => $price,
        'status' => 'pending',
        'payment_status' => 'pending',
        'notes' => "Room type booking: {$roomType}"
    ];

    $bookingId = $db->insert('bookings', $bookingData);

    if ($bookingId) {
        // Update room occupancy
        $db->update('rooms', 
            ['current_occupancy' => $availableRoom['current_occupancy'] + 1], 
            'id = ?', 
            [$availableRoom['id']]
        );

        // Log successful booking
        error_log("Room type booking created: ID {$bookingId}, User {$userId}, Room {$availableRoom['id']}, Type {$roomType}");

        jsonResponse([
            'success' => true,
            'message' => 'Room booking request submitted successfully! You will be contacted for confirmation.',
            'booking_id' => $bookingId,
            'room_number' => $availableRoom['room_number'],
            'total_amount' => number_format($price, 0)
        ]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Failed to create booking. Please try again.']);
    }

} catch (Exception $e) {
    error_log("Room type booking error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());

    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while processing your booking. Please try again.',
        'debug' => $e->getMessage() // Remove this in production
    ], 500);
}
?>
