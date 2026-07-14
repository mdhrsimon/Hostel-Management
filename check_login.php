<?php
require_once 'php/config.php';

echo "<h2>🔍 Login Status Check</h2>";

if (!isLoggedIn()) {
    echo "<p style='color: red;'>❌ You are not logged in!</p>";
    echo "<p><a href='login.html'>Click here to login</a></p>";
} else {
    echo "<p style='color: green;'>✅ You are logged in!</p>";
    echo "<p><strong>User ID:</strong> " . $_SESSION['user_id'] . "</p>";
    echo "<p><strong>Username:</strong> " . $_SESSION['username'] . "</p>";
    echo "<p><strong>User Type:</strong> " . $_SESSION['user_type'] . "</p>";
    
    echo "<h3>🎯 Where should you go?</h3>";
    
    if ($_SESSION['user_type'] === 'admin') {
        echo "<p>You are logged in as an <strong>Admin</strong>.</p>";
        echo "<p>✅ <a href='admin/dashboard.php'>Go to Admin Dashboard</a> - Manage bookings, users, rooms</p>";
        echo "<p>❌ Admins cannot book rooms (only manage them)</p>";
    } else {
        echo "<p>You are logged in as a <strong>User</strong>.</p>";
        echo "<p>✅ <a href='user/dashboard.php'>Go to User Dashboard</a> - Book rooms, view your bookings</p>";
        echo "<p>❌ <a href='admin/dashboard.php'>Admin Dashboard</a> - You don't have access</p>";
    }
    
    echo "<h3>🔄 Want to switch?</h3>";
    echo "<p><a href='php/logout.php'>Logout</a> and login with different credentials</p>";
}

echo "<h3>📋 Test Accounts</h3>";
echo "<p><strong>User Account:</strong></p>";
echo "<ul>";
echo "<li>Username: <code>testuser</code></li>";
echo "<li>Password: <code>password123</code></li>";
echo "<li>Purpose: Book rooms, view bookings</li>";
echo "</ul>";

echo "<p><strong>Admin Account:</strong></p>";
echo "<ul>";
echo "<li>Username: <code>admin</code></li>";
echo "<li>Password: <code>admin123</code></li>";
echo "<li>Purpose: Manage bookings, users, rooms</li>";
echo "</ul>";
?>
