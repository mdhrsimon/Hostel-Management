<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if admin is logged in
if (!isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
    jsonResponse(['success' => false, 'message' => 'Admin access required'], 401);
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    $action = trim($_POST['action'] ?? '');
    $bookingId = intval($_POST['booking_id'] ?? 0);

    // Validate input
    if (empty($action) || $bookingId <= 0) {
        jsonResponse(['success' => false, 'message' => 'Action and booking ID are required']);
    }

    if (!in_array($action, ['approve', 'reject'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid action']);
    }

    // Get booking details
    $booking = $db->fetch("
        SELECT b.*, r.room_number, u.full_name 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        JOIN users u ON b.user_id = u.id 
        WHERE b.id = ?
    ", [$bookingId]);

    if (!$booking) {
        jsonResponse(['success' => false, 'message' => 'Booking not found']);
    }

    if ($booking['status'] !== 'pending') {
        jsonResponse(['success' => false, 'message' => 'Only pending bookings can be approved or rejected']);
    }

    if ($action === 'approve') {
        // Approve booking
        $updateResult = $db->update('bookings', 
            ['status' => 'confirmed'], 
            'id = ?', 
            [$bookingId]
        );

        if ($updateResult) {
            // Log the action
            error_log("Booking {$bookingId} approved by admin {$_SESSION['username']}");

            jsonResponse([
                'success' => true,
                'message' => 'Booking approved successfully',
                'booking_id' => $bookingId,
                'new_status' => 'confirmed'
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to approve booking']);
        }

    } elseif ($action === 'reject') {
        // Reject booking
        $updateResult = $db->update('bookings', 
            ['status' => 'cancelled'], 
            'id = ?', 
            [$bookingId]
        );

        if ($updateResult) {
            // Update room occupancy (decrease by 1)
            $room = $db->fetch("SELECT * FROM rooms WHERE id = ?", [$booking['room_id']]);
            if ($room && $room['current_occupancy'] > 0) {
                $db->update('rooms', 
                    ['current_occupancy' => $room['current_occupancy'] - 1], 
                    'id = ?', 
                    [$booking['room_id']]
                );
            }

            // Log the action
            error_log("Booking {$bookingId} rejected by admin {$_SESSION['username']}");

            jsonResponse([
                'success' => true,
                'message' => 'Booking rejected successfully',
                'booking_id' => $bookingId,
                'new_status' => 'cancelled'
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to reject booking']);
        }
    }

} catch (Exception $e) {
    error_log("Admin booking action error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());

    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while processing the booking action.',
        'debug' => $e->getMessage() // Remove this in production
    ], 500);
}
?>
