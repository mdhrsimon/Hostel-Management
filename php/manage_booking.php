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
    $bookingId = intval($_POST['bookingId'] ?? 0);
    $action = sanitizeInput($_POST['action'] ?? '');
    
    // Validate input
    if (!$bookingId || !$action) {
        jsonResponse(['success' => false, 'message' => 'Booking ID and action are required']);
    }
    
    // Check if booking exists and belongs to the user
    $booking = $db->fetch("
        SELECT b.*, r.room_number 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.id = ? AND b.user_id = ?
    ", [$bookingId, $userId]);
    
    if (!$booking) {
        jsonResponse(['success' => false, 'message' => 'Booking not found or access denied']);
    }
    
    switch ($action) {
        case 'cancel':
            // Only allow cancellation of pending or confirmed bookings
            if (!in_array($booking['status'], ['pending', 'confirmed'])) {
                jsonResponse(['success' => false, 'message' => 'This booking cannot be cancelled']);
            }
            
            // Update booking status
            $db->update('bookings', 
                ['status' => 'cancelled'], 
                'id = ?', 
                [$bookingId]
            );
            
            // If the booking was confirmed, make the room available again
            if ($booking['status'] === 'confirmed') {
                $db->update('rooms', 
                    ['status' => 'available', 'current_occupancy' => 0], 
                    'id = ?', 
                    [$booking['room_id']]
                );
            }
            
            $message = 'Booking cancelled successfully';
            break;
            
        case 'modify':
            // Handle booking modification (future feature)
            jsonResponse(['success' => false, 'message' => 'Booking modification is not yet available']);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action']);
    }
    
    // Log the action
    $logData = [
        'user_id' => $userId,
        'user_type' => 'user',
        'action' => $action . '_booking',
        'details' => ucfirst($action) . " booking for room {$booking['room_number']}",
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
    
    jsonResponse([
        'success' => true,
        'message' => $message,
        'booking_id' => $bookingId,
        'action' => $action
    ]);
    
} catch (Exception $e) {
    error_log("Manage booking error: " . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while processing your request. Please try again.'
    ], 500);
}
?>
