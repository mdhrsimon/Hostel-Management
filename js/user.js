// User Dashboard JavaScript

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeUserDashboard();
    initializeEventListeners();
    setMinDate();

    // Check if we should show booking section (from login redirect)
    if (window.location.hash === '#booking') {
        showSection('booking');
        // Remove the hash from URL
        history.replaceState(null, null, window.location.pathname);
    }
});

// Initialize user dashboard
function initializeUserDashboard() {
    // Show dashboard section by default
    showSection('dashboard');
    
    // Initialize profile form
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }
    
    // Initialize booking form
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', handleBookingSubmit);
    }
}

// Initialize event listeners
function initializeEventListeners() {
    // Modal close on outside click
    window.addEventListener('click', function(event) {
        const bookingModal = document.getElementById('bookingModal');
        if (event.target === bookingModal) {
            closeBookingModal();
        }
    });
    
    // Escape key to close modals
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeBookingModal();
        }
    });
}

// Set minimum date for booking
function setMinDate() {
    const today = new Date().toISOString().split('T')[0];
    const checkInDate = document.getElementById('checkInDate');
    const checkOutDate = document.getElementById('checkOutDate');
    
    if (checkInDate) {
        checkInDate.min = today;
        checkInDate.addEventListener('change', function() {
            if (checkOutDate) {
                checkOutDate.min = this.value;
            }
        });
    }
}

// Show section function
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
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    // Add active class to corresponding nav item
    const activeNavItem = document.querySelector(`[onclick="showSection('${sectionId}')"]`);
    if (activeNavItem) {
        activeNavItem.classList.add('active');
    }
    
    // Update URL hash
    window.location.hash = sectionId;
}

// Filter rooms function
function filterRooms() {
    const typeFilter = document.getElementById('roomTypeFilter').value;
    const priceFilter = document.getElementById('priceFilter').value;
    const roomCards = document.querySelectorAll('.room-card');
    
    roomCards.forEach(card => {
        let showCard = true;
        
        // Filter by room type
        if (typeFilter && card.dataset.type !== typeFilter) {
            showCard = false;
        }
        
        // Filter by price range
        if (priceFilter && showCard) {
            const price = parseFloat(card.dataset.price);
            
            switch (priceFilter) {
                case '0-300':
                    showCard = price <= 300;
                    break;
                case '300-400':
                    showCard = price > 300 && price <= 400;
                    break;
                case '400-500':
                    showCard = price > 400 && price <= 500;
                    break;
                case '500+':
                    showCard = price > 500;
                    break;
            }
        }
        
        // Show or hide card
        card.style.display = showCard ? 'block' : 'none';
    });
}

// Book room function
function bookRoom(roomId, roomNumber) {
    document.getElementById('roomId').value = roomId;
    document.getElementById('selectedRoom').textContent = `Room ${roomNumber}`;
    document.getElementById('bookingModal').style.display = 'block';
    
    // Focus on check-in date
    setTimeout(() => {
        document.getElementById('checkInDate').focus();
    }, 300);
}

// Close booking modal
function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
    document.getElementById('bookingForm').reset();
}

// Book room type function (for simplified booking)
function bookRoomType(roomType, price) {
    // Show immediate booking confirmation
    showBookedMessage(roomType, price);
}

// Show simple "Booked" message
function showBookedMessage(roomType, price) {
    // Create a simple booked overlay
    const bookedHTML = `
        <div id="bookedOverlay" class="booked-overlay">
            <div class="booked-content">
                <div class="booked-icon">✅</div>
                <h2>Booked!</h2>
                <p>Your <strong>${roomType}</strong> room has been reserved.</p>
                <p class="booked-price">Rs. ${price.toLocaleString()}/month</p>
                <button class="booked-ok-btn" onclick="closeBookedMessage()">OK</button>
            </div>
        </div>
    `;

    // Add to page
    document.body.insertAdjacentHTML('beforeend', bookedHTML);

    // Show overlay
    document.getElementById('bookedOverlay').style.display = 'flex';

    // Auto close after 3 seconds
    setTimeout(() => {
        closeBookedMessage();
    }, 3000);
}

// Close booked message
function closeBookedMessage() {
    const overlay = document.getElementById('bookedOverlay');
    if (overlay) {
        overlay.remove();
    }
}

// Show simple date picker modal
function showDatePickerModal(roomType, price) {
    // Remove existing modal if any
    const existingModal = document.getElementById('simpleDateModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Create modal HTML
    const modalHTML = `
        <div id="simpleDateModal" class="simple-modal">
            <div class="simple-modal-content">
                <div class="simple-modal-header">
                    <h3><i class="fas fa-calendar-alt"></i> Book ${roomType} Room</h3>
                    <span class="simple-close" onclick="closeSimpleDateModal()">&times;</span>
                </div>
                <div class="simple-modal-body">
                    <div class="booking-summary">
                        <p><strong>Room Type:</strong> ${roomType}</p>
                        <p><strong>Price:</strong> Rs. ${price.toLocaleString()}/month</p>
                    </div>
                    <div class="date-input-group">
                        <label for="simpleCheckInDate">Check-in Date:</label>
                        <input type="date" id="simpleCheckInDate" name="checkInDate" required>
                    </div>
                    <div class="simple-modal-actions">
                        <button class="btn-cancel" onclick="closeSimpleDateModal()">Cancel</button>
                        <button class="btn-confirm" onclick="confirmSimpleBooking('${roomType}', ${price})">
                            <i class="fas fa-check"></i> Book Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('simpleCheckInDate').min = today;
    document.getElementById('simpleCheckInDate').value = today;

    // Show modal
    document.getElementById('simpleDateModal').style.display = 'flex';

    // Add keyboard event listeners
    document.addEventListener('keydown', handleSimpleModalKeydown);

    // Focus on date input
    setTimeout(() => {
        document.getElementById('simpleCheckInDate').focus();
    }, 100);
}

// Close simple date modal
function closeSimpleDateModal() {
    const modal = document.getElementById('simpleDateModal');
    if (modal) {
        modal.remove();
        // Remove keyboard event listener
        document.removeEventListener('keydown', handleSimpleModalKeydown);
    }
}

// Handle keyboard events for simple modal
function handleSimpleModalKeydown(event) {
    if (event.key === 'Escape') {
        closeSimpleDateModal();
    } else if (event.key === 'Enter') {
        event.preventDefault();
        const modal = document.getElementById('simpleDateModal');
        if (modal) {
            // Get room type and price from the modal
            const roomTypeText = modal.querySelector('h3').textContent;
            const roomType = roomTypeText.match(/Book (.+) Room/)[1];
            const priceText = modal.querySelector('.booking-summary p:nth-child(2)').textContent;
            const price = parseInt(priceText.match(/Rs\. ([\d,]+)/)[1].replace(/,/g, ''));

            confirmSimpleBooking(roomType, price);
        }
    }
}

// Confirm simple booking
function confirmSimpleBooking(roomType, price) {
    const checkInDate = document.getElementById('simpleCheckInDate').value;

    if (!checkInDate) {
        showMessage('Please select a check-in date', 'error');
        return;
    }

    // Validate date is not in the past
    const selectedDate = new Date(checkInDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate < today) {
        showMessage('Check-in date cannot be in the past', 'error');
        return;
    }

    // Close modal
    closeSimpleDateModal();

    // Create booking data
    const bookingData = {
        roomType: roomType,
        price: price,
        checkInDate: checkInDate
    };

    // Submit booking
    submitRoomTypeBooking(bookingData);
}

// Submit room type booking
function submitRoomTypeBooking(bookingData) {
    const formData = new FormData();
    formData.append('roomType', bookingData.roomType);
    formData.append('price', bookingData.price);
    formData.append('checkInDate', bookingData.checkInDate);

    fetch('../php/book_room_type.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show simple success message
            showMessage('✅ Booked! Your room has been reserved.', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showMessage('Booking failed: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Booking error:', error);
        showMessage('An error occurred while processing your booking. Please try again.', 'error');
    });
}

// Handle booking form submission
function handleBookingSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const checkInDate = formData.get('checkInDate');
    const checkOutDate = formData.get('checkOutDate');
    
    // Validate dates
    if (!checkInDate) {
        showMessage('Please select a check-in date.', 'error');
        return;
    }
    
    const today = new Date();
    const checkIn = new Date(checkInDate);
    
    if (checkIn < today) {
        showMessage('Check-in date cannot be in the past.', 'error');
        return;
    }
    
    if (checkOutDate) {
        const checkOut = new Date(checkOutDate);
        if (checkOut <= checkIn) {
            showMessage('Check-out date must be after check-in date.', 'error');
            return;
        }
    }
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Booking...';
    submitBtn.disabled = true;
    
    // Submit booking
    fetch('../php/book_room.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Room booked successfully! Awaiting confirmation.', 'success');
            closeBookingModal();
            // Refresh the page to show updated bookings
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showMessage(data.message || 'Booking failed. Please try again.', 'error');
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

// Cancel booking function
function cancelBooking(bookingId) {
    if (!confirm('Are you sure you want to cancel this booking?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('bookingId', bookingId);
    formData.append('action', 'cancel');
    
    fetch('../php/manage_booking.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Booking cancelled successfully.', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showMessage(data.message || 'Failed to cancel booking.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    });
}

// Make payment function
function makePayment(bookingId) {
    // In a real application, this would integrate with a payment gateway
    // For demo purposes, we'll simulate a payment
    
    if (!confirm('Proceed with payment? (This is a demo - no actual payment will be processed)')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('bookingId', bookingId);
    formData.append('paymentMethod', 'demo');
    
    fetch('../php/process_payment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Payment processed successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showMessage(data.message || 'Payment failed. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred. Please try again.', 'error');
    });
}

// Handle profile update
function handleProfileUpdate(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    // Validate form
    const fullName = formData.get('fullName').trim();
    const email = formData.get('email').trim();
    const phone = formData.get('phone').trim();
    
    if (!fullName || fullName.length < 2) {
        showMessage('Please enter a valid full name.', 'error');
        return;
    }
    
    if (!isValidEmail(email)) {
        showMessage('Please enter a valid email address.', 'error');
        return;
    }
    
    if (!isValidPhone(phone)) {
        showMessage('Please enter a valid phone number.', 'error');
        return;
    }
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Updating...';
    submitBtn.disabled = true;
    
    // Submit profile update
    fetch('../php/update_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Profile updated successfully!', 'success');
        } else {
            showMessage(data.message || 'Failed to update profile.', 'error');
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

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset the form? All changes will be lost.')) {
        location.reload();
    }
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

// Handle URL hash on page load
window.addEventListener('load', function() {
    const hash = window.location.hash.substring(1);
    if (hash && document.getElementById(hash)) {
        showSection(hash);
    }
});

// Handle browser back/forward buttons
window.addEventListener('hashchange', function() {
    const hash = window.location.hash.substring(1);
    if (hash && document.getElementById(hash)) {
        showSection(hash);
    }
});
