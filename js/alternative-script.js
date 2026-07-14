// Alternative Design JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for navigation links (only for same-page anchors)
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = targetSection.offsetTop - navbarHeight - 20;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

    // Navbar background on scroll
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        } else {
            navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        }
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe feature cards and room cards
    const animateElements = document.querySelectorAll('.feature-card, .room-card');
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });

    // Button click handlers - only for buttons without onclick attribute
    const bookButtons = document.querySelectorAll('.btn-primary-alt:not([onclick]), .btn-room:not([onclick]), .btn-cta-primary:not([onclick])');
    bookButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Redirect to login for booking
            window.location.href = 'login.html';
        });
    });

    const tourButtons = document.querySelectorAll('.btn-secondary-alt:not([onclick]), .btn-cta-secondary:not([onclick])');
    tourButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Scroll to about section for tour/explore
            document.getElementById('about').scrollIntoView({behavior: 'smooth'});
        });
    });
});

// Login modal function (placeholder)
function showLoginModal() {
    // Redirect to login page
    window.location.href = 'login.html';
}

// Add some interactive effects
document.addEventListener('DOMContentLoaded', function() {
    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const heroImage = document.querySelector('.image-card');

        if (heroImage) {
            const speed = scrolled * 0.2;
            heroImage.style.transform = `translateY(${speed}px)`;
        }
    });

    // Counter animation for stats
    const statNumbers = document.querySelectorAll('.stat-item h3');
    
    const animateCounter = (element, target) => {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            
            if (target === 500) {
                element.textContent = Math.floor(current) + '+';
            } else if (target === 24) {
                element.textContent = Math.floor(current) + '/7';
            } else if (target === 4.8) {
                element.textContent = current.toFixed(1) + '★';
            }
        }, 20);
    };

    // Trigger counter animation when stats come into view
    const statsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statItems = entry.target.querySelectorAll('.stat-item h3');
                statItems.forEach((item, index) => {
                    const targets = [500, 24, 4.8];
                    setTimeout(() => {
                        animateCounter(item, targets[index]);
                    }, index * 200);
                });
                statsObserver.unobserve(entry.target);
            }
        });
    });

    const heroStats = document.querySelector('.hero-stats');
    if (heroStats) {
        statsObserver.observe(heroStats);
    }
});

// Add hover effects for cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.feature-card, .room-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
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
