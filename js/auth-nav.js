// Authentication Navigation Handler
// This script checks login status and updates navigation accordingly

function updateAuthNavigation() {
    fetch('php/check_login_status.php')
        .then(response => response.json())
        .then(data => {
            const authLink = document.getElementById('auth-link');
            if (!authLink) return; // Exit if auth link not found
            
            if (data.logged_in) {
                // User is logged in, show dashboard link
                if (data.user_type === 'admin') {
                    authLink.href = 'admin/dashboard.php';
                    authLink.textContent = 'Admin Dashboard';
                } else {
                    authLink.href = '#';
                    authLink.textContent = 'Dashboard';
                    authLink.onclick = (e) => {
                        e.preventDefault();
                        showUserDashboard();
                    };
                }
                authLink.classList.remove('login-btn');
                authLink.classList.add('dashboard-btn');

                // Enable booking buttons for logged-in users
                enableBookingButtons();

                // Add user info if there's a container for it
                const userInfo = document.getElementById('user-info');
                if (userInfo) {
                    userInfo.innerHTML = `
                        <span class="user-welcome">Welcome, ${data.full_name}</span>
                        <a href="php/logout.php" class="logout-link">Logout</a>
                    `;
                    userInfo.style.display = 'block';
                }
            } else {
                // User is not logged in, show login link
                authLink.href = 'login.html';
                authLink.textContent = 'Login';
                authLink.classList.remove('dashboard-btn');
                authLink.classList.add('login-btn');
                
                // Hide user info
                const userInfo = document.getElementById('user-info');
                if (userInfo) {
                    userInfo.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            // On error, default to login state
            const authLink = document.getElementById('auth-link');
            if (authLink) {
                authLink.href = 'login.html';
                authLink.textContent = 'Login';
                authLink.classList.remove('dashboard-btn');
                authLink.classList.add('login-btn');
            }
        });
}

// Update navigation when page loads
document.addEventListener('DOMContentLoaded', updateAuthNavigation);

// Function to enable booking buttons for logged-in users
function enableBookingButtons() {
    const bookButtons = document.querySelectorAll('[onclick*="redirectToLogin"]');
    bookButtons.forEach(button => {
        // Update button appearance to show it's enabled
        button.style.opacity = '1';
        button.style.pointerEvents = 'auto';
        button.disabled = false;

        // Add a subtle indicator that booking is enabled
        if (!button.querySelector('.booking-enabled-indicator')) {
            const indicator = document.createElement('i');
            indicator.className = 'fas fa-check-circle booking-enabled-indicator';
            indicator.style.marginLeft = '0.5rem';
            indicator.style.color = '#28a745';
            indicator.style.fontSize = '0.8rem';
            button.appendChild(indicator);
        }
    });
}

// Function to show user dashboard modal
function showUserDashboard() {
    fetch('php/check_login_status.php')
        .then(response => response.json())
        .then(data => {
            if (data.logged_in && data.user_type === 'user') {
                // Directly redirect to user dashboard
                window.location.href = 'user/dashboard.php';
            } else if (data.logged_in && data.user_type === 'admin') {
                // Redirect admin to admin dashboard
                window.location.href = 'admin/dashboard.php';
            } else {
                // Not logged in, redirect to login
                window.location.href = 'login.html';
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            window.location.href = 'login.html';
        });
}

// Function to redirect to login for booking (used by room booking buttons)
function redirectToLogin() {
    fetch('php/check_login_status.php')
        .then(response => response.json())
        .then(data => {
            if (data.logged_in) {
                // User is logged in, show booking modal or enable booking
                if (data.user_type === 'admin') {
                    window.location.href = 'admin/dashboard.php';
                } else {
                    // Enable booking functionality
                    enableBookingForUser();
                }
            } else {
                // User is not logged in, redirect to login page
                // Store current page for redirect after login
                sessionStorage.setItem('redirectAfterLogin', window.location.href);
                window.location.href = 'login.html';
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            // On error, redirect to login
            window.location.href = 'login.html';
        });
}

// Function to enable booking for logged-in users
function enableBookingForUser() {
    // Directly redirect to user dashboard for booking
    window.location.href = 'user/dashboard.php';
}

// Simplified functions - no modals, direct redirects
