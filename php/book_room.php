<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
requireUser();

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    $userId = $_SESSION['user_id'];
    $roomId = intval($_POST['roomId'] ?? 0);
    $checkInDate = sanitizeInput($_POST['checkInDate'] ?? '');
    $checkOutDate = sanitizeInput($_POST['checkOutDate'] ?? '');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    // Validate input
    if (!$roomId || !$checkInDate) {
        jsonResponse(['success' => false, 'message' => 'Room ID and check-in date are required']);
    }
    
    // Validate dates
    $today = date('Y-m-d');
    if ($checkInDate < $today) {
        jsonResponse(['success' => false, 'message' => 'Check-in date cannot be in the past']);
    }
    
    if ($checkOutDate && $checkOutDate <= $checkInDate) {
        jsonResponse(['success' => false, 'message' => 'Check-out date must be after check-in date']);
    }
    
    // Check if room exists and is available
    $room = $db->fetch("SELECT * FROM rooms WHERE id = ? AND status = 'available'", [$roomId]);
    if (!$room) {
        jsonResponse(['success' => false, 'message' => 'Room not found or not available']);
    }
    
    // Check if user already has an active booking for this room
    $existingBooking = $db->fetch("
        SELECT id FROM bookings 
        WHERE user_id = ? AND room_id = ? 
        AND status IN ('pending', 'confirmed', 'checked_in')
    ", [$userId, $roomId]);
    
    if ($existingBooking) {
        jsonResponse(['success' => false, 'message' => 'You already have an active booking for this room']);
    }
    
    // Check for conflicting bookings
    $conflictQuery = "
        SELECT id FROM bookings 
        WHERE room_id = ? 
        AND status IN ('confirmed', 'checked_in')
        AND (
            (check_in_date <= ? AND (check_out_date IS NULL OR check_out_date > ?))
            OR (? <= check_in_date AND (? IS NULL OR ? > check_in_date))
        )
    ";
    
    $conflictParams = [$roomId, $checkInDate, $checkInDate, $checkInDate, $checkOutDate, $checkOutDate];
    $conflictingBooking = $db->fetch($conflictQuery, $conflictParams);
    
    if ($conflictingBooking) {
        jsonResponse(['success' => false, 'message' => 'Room is not available for the selected dates']);
    }
    
    // Calculate total amount (for now, just use monthly rent)
    $totalAmount = $room['rent_per_month'];
    
    // If check-out date is provided, calculate based on duration
    if ($checkOutDate) {
        $checkIn = new DateTime($checkInDate);
        $checkOut = new DateTime($checkOutDate);
        $interval = $checkIn->diff($checkOut);
        $days = $interval->days;
        
        // Calculate daily rate (monthly rent / 30)
        $dailyRate = $room['rent_per_month'] / 30;
        $totalAmount = $dailyRate * $days;
    }
    
    // Create booking
    $bookingData = [
        'user_id' => $userId,
        'room_id' => $roomId,
        'check_in_date' => $checkInDate,
        'check_out_date' => $checkOutDate ?: null,
        'total_amount' => $totalAmount,
        'status' => 'pending',
        'notes' => $notes
    ];
    
    $bookingId = $db->insert('bookings', $bookingData);
    
    if (!$bookingId) {
        jsonResponse(['success' => false, 'message' => 'Failed to create booking'], 500);
    }
    
    // Log the booking action
    $logData = [
        'user_id' => $userId,
        'user_type' => 'user',
        'action' => 'book_room',
        'details' => "Booked room {$room['room_number']} for {$checkInDate}",
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
    
    jsonResponse([
        'success' => true,
        'message' => 'Room booked successfully! Your booking is pending confirmation.',
        'booking' => [
            'id' => $bookingId,
            'room_number' => $room['room_number'],
            'check_in_date' => $checkInDate,
            'check_out_date' => $checkOutDate,
            'total_amount' => $totalAmount,
            'status' => 'pending'
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Booking error: " . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while processing your booking. Please try again.'
    ], 500);
}
?>
