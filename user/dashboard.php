<?php
require_once '../php/config.php';
requireUser();

// Get user's bookings and profile information
try {
    $userId = $_SESSION['user_id'];
    
    // Get user profile
    $userProfile = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
    
    // Get user's bookings
    $userBookings = $db->fetchAll("
        SELECT b.*, r.room_number, r.room_type, r.rent_per_month 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC
    ", [$userId]);
    
    // Get available rooms
    $availableRooms = $db->fetchAll("
        SELECT * FROM rooms 
        WHERE status = 'available' 
        ORDER BY room_number
    ");
    
    // Get user's payments
    $userPayments = $db->fetchAll("
        SELECT p.*, b.check_in_date, r.room_number 
        FROM payments p 
        JOIN bookings b ON p.booking_id = b.id 
        JOIN rooms r ON b.room_id = r.id 
        WHERE p.user_id = ? 
        ORDER BY p.created_at DESC 
        LIMIT 5
    ", [$userId]);
    
} catch (Exception $e) {
    error_log("User dashboard error: " . $e->getMessage());
    $userProfile = null;
    $userBookings = [];
    $availableRooms = [];
    $userPayments = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Hostel Management System</title>
    <link rel="stylesheet" href="../css/user.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="user-container">
        <!-- Header -->
        <header class="user-header">
            <div class="header-left">
                <div class="logo">
                    <i class="fas fa-building"></i>
                    <h1>HMS Student Portal</h1>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                </div>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="user-nav">
            <a href="#dashboard" class="nav-item active" onclick="showSection('dashboard')">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
            <a href="#booking" class="nav-item" onclick="showSection('booking')">
                <i class="fas fa-bed"></i>
                Booking
            </a>
            <a href="#profile" class="nav-item" onclick="showSection('profile')">
                <i class="fas fa-user"></i>
                Profile
            </a>
        </nav>

        <!-- Main Content -->
        <main class="user-main">
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="section-header">
                    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
                    <p>Your booking overview and management</p>
                </div>

                <div class="dashboard-content">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3><i class="fas fa-calendar-check"></i> My Bookings</h3>
                        </div>
                        <div class="card-content">
                            <?php if (empty($userBookings)): ?>
                                <div class="no-booking">
                                    <i class="fas fa-bed" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                                    <p>No bookings found</p>
                                    <button class="action-btn primary" onclick="showSection('booking')">
                                        <i class="fas fa-plus"></i>
                                        Make Your First Booking
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="bookings-table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Room</th>
                                                <th>Type</th>
                                                <th>Check-in</th>
                                                <th>Rent</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($userBookings as $booking): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                                                    <td><?php echo ucfirst($booking['room_type']); ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                                                    <td>Rs. <?php echo number_format($booking['total_amount'] ?? $booking['rent_per_month'], 0); ?></td>
                                                    <td>
                                                        <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                            <?php echo ucfirst(str_replace('_', ' ', $booking['status'])); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($booking['status'] === 'pending' || $booking['status'] === 'confirmed'): ?>
                                                            <button class="cancel-btn" onclick="cancelBooking(<?php echo $booking['id']; ?>)">
                                                                <i class="fas fa-times"></i>
                                                                Cancel
                                                            </button>
                                                        <?php else: ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Booking Section -->
            <section id="booking" class="content-section">
                <div class="section-header">
                    <h2><i class="fas fa-bed"></i> Available Rooms</h2>
                    <p>Choose from our available room types</p>
                </div>

                <div class="room-types-grid">
                    <!-- 1 Seater Room -->
                    <div class="room-type-card">
                        <div class="room-type-image">
                            <img src="../images/1seater.jfif" alt="1 Seater Room">
                        </div>
                        <div class="room-type-content">
                            <h3>1 Seater</h3>
                            <p class="room-type-price">Rs. 12,000<span>/month</span></p>
                            <p class="room-description">Perfect for individuals who prefer privacy and personal space</p>
                            <div class="room-features">
                                <ul>
                                    <li><i class="fas fa-user"></i> Single occupancy</li>
                                    <li><i class="fas fa-shower"></i> Shared bathroom</li>
                                    <li><i class="fas fa-desk"></i> Study desk</li>
                                    <li><i class="fas fa-wifi"></i> Wi-Fi included</li>
                                </ul>
                            </div>
                            <button class="book-btn" onclick="bookRoomType('1-seater', 12000)">
                                <i class="fas fa-calendar-plus"></i>
                                Book Now
                            </button>
                        </div>
                    </div>

                    <!-- 2 Seater Room -->
                    <div class="room-type-card">
                        <div class="room-type-image">
                            <img src="../images/2seater.jfif" alt="2 Seater Room">
                        </div>
                        <div class="room-type-content">
                            <h3>2 Seater</h3>
                            <p class="room-type-price">Rs. 6,000<span>/month</span></p>
                            <p class="room-description">Great for making friends and sharing experiences</p>
                            <div class="room-features">
                                <ul>
                                    <li><i class="fas fa-users"></i> 2 people sharing</li>
                                    <li><i class="fas fa-shower"></i> Shared bathroom</li>
                                    <li><i class="fas fa-bed"></i> Bunk beds</li>
                                    <li><i class="fas fa-wifi"></i> Wi-Fi included</li>
                                </ul>
                            </div>
                            <button class="book-btn" onclick="bookRoomType('2-seater', 6000)">
                                <i class="fas fa-calendar-plus"></i>
                                Book Now
                            </button>
                        </div>
                    </div>

                    <!-- 4 Seater Room -->
                    <div class="room-type-card">
                        <div class="room-type-image">
                            <img src="../images/4seater.jfif" alt="4 Seater Room">
                        </div>
                        <div class="room-type-content">
                            <h3>4 Seater</h3>
                            <p class="room-type-price">Rs. 4,500<span>/month</span></p>
                            <p class="room-description">Affordable shared accommodation with good facilities</p>
                            <div class="room-features">
                                <ul>
                                    <li><i class="fas fa-users"></i> 4 people sharing</li>
                                    <li><i class="fas fa-shower"></i> Shared bathroom</li>
                                    <li><i class="fas fa-bed"></i> Bunk beds</li>
                                    <li><i class="fas fa-wifi"></i> Wi-Fi included</li>
                                </ul>
                            </div>
                            <button class="book-btn" onclick="bookRoomType('4-seater', 4500)">
                                <i class="fas fa-calendar-plus"></i>
                                Book Now
                            </button>
                        </div>
                    </div>

                    <!-- 6 Seater Room -->
                    <div class="room-type-card">
                        <div class="room-type-image">
                            <img src="../images/6seater.jfif" alt="6 Seater Room">
                        </div>
                        <div class="room-type-content">
                            <h3>6 Seater</h3>
                            <p class="room-type-price">Rs. 4,000<span>/month</span></p>
                            <p class="room-description">Budget-friendly option for students</p>
                            <div class="room-features">
                                <ul>
                                    <li><i class="fas fa-users"></i> 6 people sharing</li>
                                    <li><i class="fas fa-shower"></i> Shared bathroom</li>
                                    <li><i class="fas fa-bed"></i> Bunk beds</li>
                                    <li><i class="fas fa-wifi"></i> Wi-Fi included</li>
                                </ul>
                            </div>
                            <button class="book-btn" onclick="bookRoomType('6-seater', 4000)">
                                <i class="fas fa-calendar-plus"></i>
                                Book Now
                            </button>
                        </div>
                    </div>

                    <!-- 8 Seater Room -->
                    <div class="room-type-card">
                        <div class="room-type-image">
                            <img src="../images/8seater.jfif" alt="8 Seater Room">
                        </div>
                        <div class="room-type-content">
                            <h3>8 Seater</h3>
                            <p class="room-type-price">Rs. 3,500<span>/month</span></p>
                            <p class="room-description">Most economical option for budget-conscious students</p>
                            <div class="room-features">
                                <ul>
                                    <li><i class="fas fa-users"></i> 8 people sharing</li>
                                    <li><i class="fas fa-shower"></i> Shared bathroom</li>
                                    <li><i class="fas fa-bed"></i> Bunk beds</li>
                                    <li><i class="fas fa-wifi"></i> Wi-Fi included</li>
                                </ul>
                            </div>
                            <button class="book-btn" onclick="bookRoomType('8-seater', 3500)">
                                <i class="fas fa-calendar-plus"></i>
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </section>





            <!-- Profile Section -->
            <section id="profile" class="content-section">
                <div class="section-header">
                    <h2>My Profile</h2>
                </div>
                
                <div class="profile-content">
                    <form id="profileForm" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullName">Full Name:</label>
                                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($userProfile['full_name'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userProfile['email'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone:</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userProfile['phone'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="username">Username:</label>
                                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($userProfile['username'] ?? ''); ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address:</label>
                            <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($userProfile['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="emergencyContact">Emergency Contact:</label>
                                <input type="text" id="emergencyContact" name="emergencyContact" value="<?php echo htmlspecialchars($userProfile['emergency_contact'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="emergencyPhone">Emergency Phone:</label>
                                <input type="tel" id="emergencyPhone" name="emergencyPhone" value="<?php echo htmlspecialchars($userProfile['emergency_phone'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeBookingModal()">&times;</span>
            <div class="modal-header">
                <h2>Book Room</h2>
            </div>
            <form id="bookingForm">
                <input type="hidden" id="roomId" name="roomId">
                <div class="form-group">
                    <label>Room:</label>
                    <span id="selectedRoom"></span>
                </div>
                <div class="form-group">
                    <label for="checkInDate">Check-in Date:</label>
                    <input type="date" id="checkInDate" name="checkInDate" required>
                </div>
                <div class="form-group">
                    <label for="checkOutDate">Check-out Date (Optional):</label>
                    <input type="date" id="checkOutDate" name="checkOutDate">
                </div>
                <div class="form-group">
                    <label for="notes">Special Requests:</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any special requests or notes..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Confirm Booking</button>
            </form>
        </div>
    </div>

    <script src="../js/user.js"></script>
</body>
</html>
