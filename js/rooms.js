// Rooms Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Get URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const selectedRoom = urlParams.get('room');
    
    // If a room is specified in URL, highlight it
    if (selectedRoom) {
        const targetRoomCard = document.querySelector(`[data-room="${selectedRoom}"]`);
        if (targetRoomCard) {
            // Scroll to the room card
            setTimeout(() => {
                targetRoomCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                
                // Highlight the room card
                targetRoomCard.classList.add('highlighted');
                
                // Remove highlight after 3 seconds
                setTimeout(() => {
                    targetRoomCard.classList.remove('highlighted');
                }, 3000);
            }, 500);
        }
    }
    
    // Handle dropdown functionality
    const dropdown = document.querySelector('.dropdown');
    const dropdownToggle = document.querySelector('.dropdown-toggle');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    if (dropdown && dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function(e) {
            e.preventDefault();
            dropdown.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }
    
    // Handle mobile menu
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Close mobile menu when clicking on a link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }
    
    // Handle book now buttons (for buttons without onclick)
    const bookButtons = document.querySelectorAll('.btn-book-room:not([onclick])');
    bookButtons.forEach(button => {
        button.addEventListener('click', function() {
            redirectToLogin();
        });
    });
});

// Function to redirect to login page
function redirectToLogin() {
    // Store the current page URL to redirect back after login
    sessionStorage.setItem('redirectAfterLogin', window.location.href);
    // Redirect to login page
    window.location.href = 'login.html';
}
