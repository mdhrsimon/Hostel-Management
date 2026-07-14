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
    $paymentMethod = sanitizeInput($_POST['paymentMethod'] ?? 'demo');
    
    // Validate input
    if (!$bookingId) {
        jsonResponse(['success' => false, 'message' => 'Booking ID is required']);
    }
    
    // Check if booking exists and belongs to the user
    $booking = $db->fetch("
        SELECT b.*, r.room_number, r.rent_per_month 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.id = ? AND b.user_id = ?
    ", [$bookingId, $userId]);
    
    if (!$booking) {
        jsonResponse(['success' => false, 'message' => 'Booking not found or access denied']);
    }
    
    // Check if booking is in a payable state
    if (!in_array($booking['status'], ['confirmed', 'pending'])) {
        jsonResponse(['success' => false, 'message' => 'This booking cannot be paid for']);
    }
    
    // Check if payment already exists
    $existingPayment = $db->fetch("
        SELECT id FROM payments 
        WHERE booking_id = ? AND status = 'completed'
    ", [$bookingId]);
    
    if ($existingPayment) {
        jsonResponse(['success' => false, 'message' => 'Payment has already been completed for this booking']);
    }
    
    // Calculate payment amount
    $amount = $booking['total_amount'] ?? $booking['rent_per_month'];
    
    // Generate transaction ID
    $transactionId = 'TXN_' . time() . '_' . $bookingId;
    
    // For demo purposes, we'll simulate payment processing
    // In a real application, you would integrate with payment gateways like:
    // - Stripe, PayPal, Razorpay, etc.
    
    $paymentStatus = 'completed'; // Simulate successful payment
    
    // In a real scenario, you would:
    // 1. Validate payment details
    // 2. Process payment through gateway
    // 3. Handle payment response
    // 4. Update status based on gateway response
    
    // Create payment record
    $paymentData = [
        'booking_id' => $bookingId,
        'user_id' => $userId,
        'amount' => $amount,
        'payment_method' => $paymentMethod,
        'transaction_id' => $transactionId,
        'status' => $paymentStatus,
        'notes' => 'Demo payment - no actual transaction processed'
    ];
    
    $paymentId = $db->insert('payments', $paymentData);
    
    if (!$paymentId) {
        jsonResponse(['success' => false, 'message' => 'Failed to record payment'], 500);
    }
    
    // Update booking payment status
    $db->update('bookings', 
        ['payment_status' => 'paid'], 
        'id = ?', 
        [$bookingId]
    );
    
    // If booking was pending, confirm it
    if ($booking['status'] === 'pending') {
        $db->update('bookings', 
            ['status' => 'confirmed'], 
            'id = ?', 
            [$bookingId]
        );
        
        // Update room status
        $db->update('rooms', 
            ['status' => 'occupied', 'current_occupancy' => 1], 
            'id = ?', 
            [$booking['room_id']]
        );
    }
    
    // Log the payment
    $logData = [
        'user_id' => $userId,
        'user_type' => 'user',
        'action' => 'make_payment',
        'details' => "Payment of $" . number_format($amount, 2) . " for room {$booking['room_number']}",
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // You can uncomment this if you create a logs table
    // $db->insert('activity_logs', $logData);
    
    // Send payment confirmation email (optional)
    // sendPaymentConfirmationEmail($booking, $paymentData);
    
    jsonResponse([
        'success' => true,
        'message' => 'Payment processed successfully!',
        'payment' => [
            'id' => $paymentId,
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'status' => $paymentStatus,
            'booking_id' => $bookingId,
            'room_number' => $booking['room_number']
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Payment processing error: " . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'An error occurred while processing your payment. Please try again.'
    ], 500);
}

// Optional: Function to send payment confirmation email
function sendPaymentConfirmationEmail($booking, $payment) {
    // Implement email sending logic here
    $userEmail = $_SESSION['email'];
    $userName = $_SESSION['full_name'];
    
    $subject = "Payment Confirmation - " . APP_NAME;
    $message = "Dear {$userName},\n\n";
    $message .= "Your payment has been successfully processed.\n\n";
    $message .= "Payment Details:\n";
    $message .= "Transaction ID: {$payment['transaction_id']}\n";
    $message .= "Amount: $" . number_format($payment['amount'], 2) . "\n";
    $message .= "Room: {$booking['room_number']}\n";
    $message .= "Date: " . date('Y-m-d H:i:s') . "\n\n";
    $message .= "Thank you for your payment!\n\n";
    $message .= "Best regards,\n";
    $message .= APP_NAME . " Team";
    
    $headers = "From: noreply@hostelmgmt.com\r\n";
    $headers .= "Reply-To: support@hostelmgmt.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Uncomment to send email
    // mail($userEmail, $subject, $message, $headers);
}
?>
