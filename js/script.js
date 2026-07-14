// Global variables
let currentUserType = '';

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    initializeNavigation();
    initializeLoginTypeSelector();

    // Make functions globally available after DOM is loaded
    window.showLoginModal = showLoginModal;
    window.closeLoginModal = closeLoginModal;
    window.showRegisterModal = showRegisterModal;
    window.closeRegisterModal = closeRegisterModal;
    window.togglePassword = togglePassword;
    window.scrollToSection = scrollToSection;

    console.log('Initialization complete');
});

// Initialize event listeners
function initializeEventListeners() {
    // Navigation login link
    const loginNavLink = document.getElementById('loginNavLink');
    if (loginNavLink) {
        loginNavLink.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Login nav link clicked');
            showLoginModal('user');
        });
    }

    // Login form submission
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLoginSubmit);
    }

    // Register form submission
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegisterSubmit);
    }

    // Modal close on outside click
    window.addEventListener('click', function(event) {
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');

        if (event.target === loginModal) {
            closeLoginModal();
        }
        if (event.target === registerModal) {
            closeRegisterModal();
        }
    });

    // Escape key to close modals
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLoginModal();
            closeRegisterModal();
        }
    });
}

// Initialize smooth navigation
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Smooth scroll to section
            const targetId = this.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Show login modal
function showLoginModal(userType = 'user') {
    console.log('showLoginModal called with userType:', userType);
    currentUserType = userType;
    const modal = document.getElementById('loginModal');

    if (!modal) {
        console.error('Login modal not found');
        return;
    }

    const typeButtons = document.querySelectorAll('.type-btn');
    const loginIcon = document.getElementById('loginIcon');
    const loginTitle = document.getElementById('loginTitle');
    const loginSubtitle = document.getElementById('loginSubtitle');
    const userTypeInput = document.getElementById('userType');
    const registerLink = document.getElementById('registerLink');
    const loginForm = document.getElementById('loginForm');

    // Set form action
    loginForm.action = 'php/login.php';

    // Update active type button
    typeButtons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.type === userType) {
            btn.classList.add('active');
        }
    });

    // Update form content based on user type
    if (userType === 'admin') {
        loginIcon.className = 'fas fa-user-shield';
        loginTitle.textContent = 'Admin Login';
        loginSubtitle.textContent = 'Sign in to access the admin dashboard and manage the hostel';
        registerLink.style.display = 'none';
    } else {
        loginIcon.className = 'fas fa-user';
        loginTitle.textContent = 'User Login';
        loginSubtitle.textContent = 'Sign in to access your hostel account and manage your bookings';
        registerLink.style.display = 'block';
    }

    userTypeInput.value = userType;
    modal.style.display = 'block';
    console.log('Modal display set to block');

    // Focus on username field
    setTimeout(() => {
        const usernameField = document.getElementById('username');
        if (usernameField) {
            usernameField.focus();
        }
    }, 300);
}

// Close login modal
function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    modal.style.display = 'none';
    clearLoginForm();
}

// Show register modal
function showRegisterModal() {
    closeLoginModal();
    const modal = document.getElementById('registerModal');
    modal.style.display = 'block';
    
    // Focus on full name field
    setTimeout(() => {
        document.getElementById('regFullName').focus();
    }, 300);
}

// Close register modal
function closeRegisterModal() {
    const modal = document.getElementById('registerModal');
    modal.style.display = 'none';
    clearRegisterForm();
}

// Clear login form
function clearLoginForm() {
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
}

// Clear register form
function clearRegisterForm() {
    const form = document.getElementById('registerForm');
    form.reset();
}

// Handle login form submission
function handleLoginSubmit(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const userType = document.getElementById('userType').value;
    
    // Basic validation
    if (!validateLoginForm(username, password)) {
        return;
    }
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Logging in...';
    submitBtn.disabled = true;
    
    // Create form data
    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    formData.append('userType', userType);
    
    // Submit form via fetch
    fetch('php/login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Login successful! Redirecting...', 'success');
            setTimeout(() => {
                if (userType === 'admin') {
                    window.location.href = 'admin/dashboard.php';
                } else {
                    window.location.href = 'user/dashboard.php';
                }
            }, 1500);
        } else {
            showMessage(data.message || 'Login failed. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Handle register form submission
function handleRegisterSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    // Validate registration form
    if (!validateRegisterForm(formData)) {
        return;
    }
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Registering...';
    submitBtn.disabled = true;
    
    // Submit form via fetch
    fetch('php/register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Registration successful! You can now login.', 'success');
            setTimeout(() => {
                closeRegisterModal();
                showLoginModal('user');
            }, 2000);
        } else {
            showMessage(data.message || 'Registration failed. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Validate login form
function validateLoginForm(username, password) {
    if (!username) {
        showMessage('Please enter your username.', 'error');
        document.getElementById('username').focus();
        return false;
    }
    
    if (!password) {
        showMessage('Please enter your password.', 'error');
        document.getElementById('password').focus();
        return false;
    }
    
    if (username.length < 3) {
        showMessage('Username must be at least 3 characters long.', 'error');
        document.getElementById('username').focus();
        return false;
    }
    
    // Remove password length validation for login
    // Users should be able to login with any password they set
    
    return true;
}

// Validate register form
function validateRegisterForm(formData) {
    const fullName = formData.get('fullName').trim();
    const email = formData.get('email').trim();
    const phone = formData.get('phone').trim();
    const username = formData.get('username').trim();
    const password = formData.get('password').trim();
    const confirmPassword = formData.get('confirmPassword').trim();
    
    if (!fullName || fullName.length < 2) {
        showMessage('Please enter a valid full name.', 'error');
        document.getElementById('regFullName').focus();
        return false;
    }
    
    if (!isValidEmail(email)) {
        showMessage('Please enter a valid email address.', 'error');
        document.getElementById('regEmail').focus();
        return false;
    }
    
    if (!isValidPhone(phone)) {
        showMessage('Please enter a valid phone number.', 'error');
        document.getElementById('regPhone').focus();
        return false;
    }
    
    if (!username || username.length < 3) {
        showMessage('Username must be at least 3 characters long.', 'error');
        document.getElementById('regUsername').focus();
        return false;
    }
    
    if (!password || password.length < 6) {
        showMessage('Password must be at least 6 characters long.', 'error');
        document.getElementById('regPassword').focus();
        return false;
    }
    
    if (password !== confirmPassword) {
        showMessage('Passwords do not match.', 'error');
        document.getElementById('regConfirmPassword').focus();
        return false;
    }
    
    return true;
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Phone validation
function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
}

// Show message function
function showMessage(message, type = 'info') {
    // Remove existing messages
    const existingMessages = document.querySelectorAll('.message');
    existingMessages.forEach(msg => msg.remove());
    
    // Create message element
    const messageDiv = document.createElement('div');
    messageDiv.className = `message message-${type}`;
    messageDiv.textContent = message;
    
    // Style the message
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        max-width: 400px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInRight 0.3s ease;
    `;
    
    // Set background color based on type
    switch(type) {
        case 'success':
            messageDiv.style.background = 'linear-gradient(135deg, #27ae60, #229954)';
            break;
        case 'error':
            messageDiv.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
            break;
        case 'warning':
            messageDiv.style.background = 'linear-gradient(135deg, #f39c12, #e67e22)';
            break;
        default:
            messageDiv.style.background = 'linear-gradient(135deg, #3498db, #2980b9)';
    }
    
    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Add to document
    document.body.appendChild(messageDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.style.animation = 'slideInRight 0.3s ease reverse';
            setTimeout(() => {
                messageDiv.remove();
            }, 300);
        }
    }, 5000);
    
    // Click to dismiss
    messageDiv.addEventListener('click', () => {
        messageDiv.remove();
    });
}

// Smooth scrolling function
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Toggle password visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle i');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'fas fa-eye';
    }
}

// Handle login type selection
function initializeLoginTypeSelector() {
    const typeButtons = document.querySelectorAll('.type-btn');
    const loginIcon = document.getElementById('loginIcon');
    const loginTitle = document.getElementById('loginTitle');
    const loginSubtitle = document.getElementById('loginSubtitle');
    const userTypeInput = document.getElementById('userType');
    const registerLink = document.getElementById('registerLink');

    typeButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            typeButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const userType = this.dataset.type;
            userTypeInput.value = userType;

            if (userType === 'admin') {
                loginIcon.className = 'fas fa-user-shield';
                loginTitle.textContent = 'Admin Login';
                loginSubtitle.textContent = 'Sign in to access the admin dashboard and manage the hostel';
                registerLink.style.display = 'none';
            } else {
                loginIcon.className = 'fas fa-user';
                loginTitle.textContent = 'User Login';
                loginSubtitle.textContent = 'Sign in to access your hostel account and manage your bookings';
                registerLink.style.display = 'block';
            }
        });
    });
}
