<?php
require_once '../php/config.php';
requireAdmin();

// Get dashboard statistics
try {
    $totalRooms = $db->fetch("SELECT COUNT(*) as count FROM rooms")['count'];
    $availableRooms = $db->fetch("SELECT COUNT(*) as count FROM rooms WHERE status = 'available'")['count'];
    $occupiedRooms = $db->fetch("SELECT COUNT(*) as count FROM rooms WHERE status = 'occupied'")['count'];
    $totalUsers = $db->fetch("SELECT COUNT(*) as count FROM users WHERE status = 'active'")['count'];
    $pendingBookings = $db->fetch("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")['count'];
    $totalRevenue = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed'")['total'];
    
    // Recent bookings
    $recentBookings = $db->fetchAll("
        SELECT b.*, u.full_name, u.email, r.room_number 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN rooms r ON b.room_id = r.id 
        ORDER BY b.created_at DESC 
        LIMIT 5
    ");
    
    // Room occupancy data
    $roomOccupancy = $db->fetchAll("
        SELECT room_type, 
               COUNT(*) as total_rooms,
               SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied_rooms
        FROM rooms 
        GROUP BY room_type
    ");
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $totalRooms = $availableRooms = $occupiedRooms = $totalUsers = $pendingBookings = 0;
    $totalRevenue = 0;
    $recentBookings = [];
    $roomOccupancy = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hostel Management System</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-building"></i>
                <h2>HMS Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="#dashboard" class="nav-item active" onclick="showSection('dashboard')">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#user-management" class="nav-item" onclick="showSection('user-management')">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
                <a href="#room-management" class="nav-item" onclick="showSection('room-management')">
                    <i class="fas fa-bed"></i>
                    <span>Room Management</span>
                </a>
                <a href="#booking-management" class="nav-item" onclick="showSection('booking-management')">
                    <i class="fas fa-calendar-check"></i>
                    <span>Booking Management</span>
                </a>
                <a href="../php/logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="main-header">
                <div class="header-left">
                    <button class="sidebar-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Dashboard</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">

                <!-- Dashboard Section -->
                <section id="dashboard" class="content-section active">
                    <div class="section-header">
                        <h2><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h2>
                        <p>System statistics and recent activity</p>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $totalUsers; ?></h3>
                                <p>Total Students</p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-bed"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $totalRooms; ?></h3>
                                <p>Total Rooms</p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon pending">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $pendingBookings; ?></h3>
                                <p>Current Bookings</p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon occupied">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php
                                    $cancelledBookings = $db->fetch("SELECT COUNT(*) as count FROM bookings WHERE status = 'cancelled'")['count'];
                                    echo $cancelledBookings;
                                ?></h3>
                                <p>Cancellations</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity and Feedback -->
                    <div class="dashboard-row">
                        <!-- Recent Bookings -->
                        <div class="dashboard-card">
                            <div class="card-header">
                                <h3><i class="fas fa-clock"></i> Recent Bookings</h3>
                            </div>
                            <div class="card-content">
                                <?php if (empty($recentBookings)): ?>
                                    <p class="no-data">No recent bookings found.</p>
                                <?php else: ?>
                                    <div class="bookings-list">
                                        <?php foreach (array_slice($recentBookings, 0, 5) as $booking): ?>
                                            <div class="booking-item">
                                                <div class="booking-info">
                                                    <h4><?php echo htmlspecialchars($booking['full_name']); ?></h4>
                                                    <p>Room: <?php echo htmlspecialchars($booking['room_number']); ?></p>
                                                    <p>Check-in: <?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></p>
                                                </div>
                                                <div class="booking-status">
                                                    <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                        <?php echo ucfirst($booking['status']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Feedback Section -->
                        <div class="dashboard-card">
                            <div class="card-header">
                                <h3><i class="fas fa-comments"></i> Recent Feedback</h3>
                            </div>
                            <div class="card-content">
                                <div class="feedback-list">
                                    <div class="feedback-item">
                                        <div class="feedback-info">
                                            <h4>John Doe</h4>
                                            <p>"Great hostel facilities and friendly staff!"</p>
                                            <small>2 days ago</small>
                                        </div>
                                        <div class="feedback-rating">
                                            <span class="rating">★★★★★</span>
                                        </div>
                                    </div>
                                    <div class="feedback-item">
                                        <div class="feedback-info">
                                            <h4>Jane Smith</h4>
                                            <p>"Clean rooms and good internet connection."</p>
                                            <small>5 days ago</small>
                                        </div>
                                        <div class="feedback-rating">
                                            <span class="rating">★★★★☆</span>
                                        </div>
                                    </div>
                                    <div class="feedback-item">
                                        <div class="feedback-info">
                                            <h4>Mike Johnson</h4>
                                            <p>"Affordable pricing and convenient location."</p>
                                            <small>1 week ago</small>
                                        </div>
                                        <div class="feedback-rating">
                                            <span class="rating">★★★★★</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- User Management Section -->
                <section id="user-management" class="content-section">
                    <div class="section-header">
                        <h2><i class="fas fa-users"></i> User Management</h2>
                        
                        <button class="btn btn-primary" onclick="showAddUserModal()">
                            <i class="fas fa-plus"></i> Add New User
                        </button>
                    </div>

                    <div class="users-table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <?php
                                $users = $db->fetchAll("SELECT * FROM users ORDER BY created_at DESC");
                                foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $user['status']; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn-small btn-primary" onclick="editUser(<?php echo $user['id']; ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn-small btn-danger" onclick="deleteUser(<?php echo $user['id']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Room Management Section -->
                <section id="room-management" class="content-section">
                    <div class="section-header">
                        <h2><i class="fas fa-bed"></i> Room Management</h2>
                        
                        <button class="btn btn-primary" onclick="showAddRoomModal()">
                            <i class="fas fa-plus"></i> Add New Room
                        </button>
                    </div>

                    <div class="rooms-table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Room #</th>
                                    <th>Type</th>
                                    <th>Capacity</th>
                                    <th>Current Occupancy</th>
                                    <th>Rent (Rs.)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="roomsTableBody">
                                <?php
                                $rooms = $db->fetchAll("SELECT * FROM rooms ORDER BY room_number ASC");
                                foreach ($rooms as $room): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                                        <td><?php echo ucfirst($room['room_type']); ?></td>
                                        <td><?php echo $room['capacity']; ?></td>
                                        <td><?php echo $room['current_occupancy']; ?>/<?php echo $room['capacity']; ?></td>
                                        <td>Rs. <?php echo number_format($room['rent_per_month'], 0); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $room['status']; ?>">
                                                <?php echo ucfirst($room['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn-small btn-primary" onclick="editRoom(<?php echo $room['id']; ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn-small btn-info" onclick="viewRoomDetails(<?php echo $room['id']; ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn-small btn-danger" onclick="deleteRoom(<?php echo $room['id']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Booking Management Section -->
                <section id="booking-management" class="content-section">
                    <div class="section-header">
                        <h2><i class="fas fa-calendar-check"></i> Booking Management</h2>
                        
                    </div>

                    <div class="bookings-table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Student Name</th>
                                    <th>Room</th>
                                    <th>Check-in Date</th>
                                    <th>Amount (Rs.)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="bookingsTableBody">
                                <?php
                                $bookings = $db->fetchAll("
                                    SELECT b.*, u.full_name, u.email, r.room_number
                                    FROM bookings b
                                    JOIN users u ON b.user_id = u.id
                                    JOIN rooms r ON b.room_id = r.id
                                    ORDER BY b.created_at DESC
                                ");
                                foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                                        <td>Rs. <?php echo number_format($booking['total_amount'], 0); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $booking['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($booking['status'] === 'pending'): ?>
                                                <button class="btn-small btn-success" onclick="approveBooking(<?php echo $booking['id']; ?>)">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button class="btn-small btn-danger" onclick="rejectBooking(<?php echo $booking['id']; ?>)">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            <?php else: ?>
                                                <button class="btn-small btn-info" onclick="viewBookingDetails(<?php echo $booking['id']; ?>)">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>


    <script>
        // Section switching functionality
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                section.classList.remove('active');
            });

            // Remove active class from all nav items
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionId).classList.add('active');

            // Add active class to clicked nav item
            event.target.closest('.nav-item').classList.add('active');
        }

        // User Management Functions
        function showAddUserModal() {
            alert('Add User Modal - To be implemented');
        }

        function editUser(userId) {
            alert('Edit User ' + userId + ' - To be implemented');
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                alert('Delete User ' + userId + ' - To be implemented');
            }
        }

        // Room Management Functions
        function showAddRoomModal() {
            alert('Add Room Modal - To be implemented');
        }

        function editRoom(roomId) {
            alert('Edit Room ' + roomId + ' - To be implemented');
        }

        function viewRoomDetails(roomId) {
            alert('View Room Details ' + roomId + ' - To be implemented');
        }

        function deleteRoom(roomId) {
            if (confirm('Are you sure you want to delete this room?')) {
                alert('Delete Room ' + roomId + ' - To be implemented');
            }
        }

        // Booking Management Functions
        function approveBooking(bookingId) {
            if (confirm('Are you sure you want to approve this booking?')) {
                fetch('../php/admin_booking_action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=approve&booking_id=' + bookingId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Booking approved successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while approving the booking.');
                });
            }
        }

        function rejectBooking(bookingId) {
            if (confirm('Are you sure you want to reject this booking?')) {
                fetch('../php/admin_booking_action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=reject&booking_id=' + bookingId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Booking rejected successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while rejecting the booking.');
                });
            }
        }

        function viewBookingDetails(bookingId) {
            alert('View Booking Details ' + bookingId + ' - To be implemented');
        }

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Show dashboard section by default
            showSection('dashboard');
        });
    </script>
</body>
</html>
