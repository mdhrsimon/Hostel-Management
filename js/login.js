// Login Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const formContainers = document.querySelectorAll('.login-form-container');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and forms
            tabButtons.forEach(tab => tab.classList.remove('active'));
            formContainers.forEach(form => form.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show corresponding form
            const targetForm = document.getElementById(targetTab + '-login');
            if (targetForm) {
                targetForm.classList.add('active');
            }
        });
    });

    // Form submission handlers
    const userLoginForm = document.getElementById('userLoginForm');
    const adminLoginForm = document.getElementById('adminLoginForm');

    if (userLoginForm) {
        userLoginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleUserLogin();
        });
    }

    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleAdminLogin();
        });
    }

    // Registration form handler
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleRegistration();
        });
    }
});

// Password toggle functionality
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleButton = passwordInput.nextElementSibling.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.classList.remove('fa-eye');
        toggleButton.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleButton.classList.remove('fa-eye-slash');
        toggleButton.classList.add('fa-eye');
    }
}

// User login handler
function handleUserLogin() {
    const username = document.getElementById('userUsername').value;
    const password = document.getElementById('userPassword').value;

    // Basic validation
    if (!username || !password) {
        showMessage('Please fill in all fields', 'error');
        return;
    }

    // Show loading state
    const submitButton = document.querySelector('#userLoginForm .login-btn');
    const originalText = submitButton.textContent;
    submitButton.textContent = 'Signing In...';
    submitButton.disabled = true;

    // Create form data
    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    formData.append('userType', 'user');

    // Send login request to PHP
    fetch('php/login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button
        submitButton.textContent = originalText;
        submitButton.disabled = false;

        if (data.success) {
            showMessage('Login successful! You can now book rooms.', 'success');

            // Close login modal/page and redirect to booking section
            setTimeout(() => {
                // Always redirect to user dashboard booking section after login
                window.location.href = 'user/dashboard.php#booking';
            }, 1000);
        } else {
            showMessage(data.message || 'Login failed', 'error');
        }
    })
    .catch(error => {
        // Reset button
        submitButton.textContent = originalText;
        submitButton.disabled = false;

        console.error('Login error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    });
}

// Admin login handler
function handleAdminLogin() {
    const username = document.getElementById('adminUsername').value;
    const password = document.getElementById('adminPassword').value;

    // Basic validation
    if (!username || !password) {
        showMessage('Please fill in all fields', 'error');
        return;
    }

    // Show loading state
    const submitButton = document.querySelector('#adminLoginForm .login-btn');
    const originalText = submitButton.textContent;
    submitButton.textContent = 'Signing In...';
    submitButton.disabled = true;

    // Create form data
    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    formData.append('userType', 'admin');

    // Send login request to PHP
    fetch('php/login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button
        submitButton.textContent = originalText;
        submitButton.disabled = false;

        if (data.success) {
            showMessage('Admin login successful! Redirecting to dashboard...', 'success');

            // Redirect to admin dashboard
            setTimeout(() => {
                window.location.href = data.redirect_url || 'admin/dashboard.php';
            }, 1000);
        } else {
            showMessage(data.message || 'Login failed', 'error');
        }
    })
    .catch(error => {
        // Reset button
        submitButton.textContent = originalText;
        submitButton.disabled = false;

        console.error('Login error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    });
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Enable booking buttons after login
function enableBookingButtons() {
    const bookButtons = document.querySelectorAll('.btn-book-room, .book-btn, [onclick*="redirectToLogin"]');
    bookButtons.forEach(button => {
        // Update button text and functionality
        if (button.textContent.includes('Book Now') || button.textContent.includes('Book')) {
            button.style.opacity = '1';
            button.style.pointerEvents = 'auto';
            button.disabled = false;

            // Update onclick to actual booking function instead of redirect
            const roomId = button.getAttribute('data-room-id');
            if (roomId) {
                button.onclick = () => openBookingModal(roomId);
            }
        }
    });
}

// Show message function
function showMessage(message, type) {
    // Remove existing messages
    const existingMessage = document.querySelector('.login-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    // Create new message
    const messageDiv = document.createElement('div');
    messageDiv.className = `login-message ${type}`;
    messageDiv.textContent = message;
    
    // Add styles
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        animation: slideIn 0.3s ease;
        ${type === 'success' ? 'background: #28a745;' : 'background: #dc3545;'}
    `;
    
    // Add animation styles
    if (!document.querySelector('#message-styles')) {
        const styles = document.createElement('style');
        styles.id = 'message-styles';
        styles.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(styles);
    }
    
    document.body.appendChild(messageDiv);
    
    // Remove message after 5 seconds
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

// Registration handling function
function handleRegistration() {
    const form = document.getElementById('registerForm');
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');

    // Validate passwords match
    const password = formData.get('password');
    const confirmPassword = formData.get('confirmPassword');

    if (password !== confirmPassword) {
        showMessage('Passwords do not match', 'error');
        return;
    }

    // Validate terms checkbox
    const termsChecked = formData.get('terms');
    if (!termsChecked) {
        showMessage('Please agree to the Terms and Conditions', 'error');
        return;
    }

    // Show loading state
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;

    // Submit registration
    fetch('php/register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Registration successful! You can now login with your credentials.', 'success');
            // Clear form
            form.reset();
            // Redirect to login page after 2 seconds
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 2000);
        } else {
            showMessage(data.message || 'Registration failed. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Registration error:', error);
        showMessage('An error occurred during registration. Please try again.', 'error');
    })
    .finally(() => {
        // Remove loading state
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
    });
}

// Form validation helpers
function validateRegistrationForm(formData) {
    const requiredFields = ['fullName', 'username', 'email', 'phone', 'password', 'confirmPassword'];

    for (let field of requiredFields) {
        if (!formData.get(field) || formData.get(field).trim() === '') {
            return { valid: false, message: `${field.replace(/([A-Z])/g, ' $1').toLowerCase()} is required` };
        }
    }

    // Email validation
    const email = formData.get('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        return { valid: false, message: 'Please enter a valid email address' };
    }

    // Phone validation
    const phone = formData.get('phone');
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    if (!phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))) {
        return { valid: false, message: 'Please enter a valid phone number' };
    }

    // Password validation
    const password = formData.get('password');
    if (password.length < 6) {
        return { valid: false, message: 'Password must be at least 6 characters long' };
    }

    return { valid: true };
}
