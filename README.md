# Hostel Management System

A comprehensive web-based hostel management system built with HTML, CSS, JavaScript, and PHP. This system provides separate interfaces for administrators and students to manage hostel operations efficiently.

## Features

### For Students:
- **User Registration & Login**: Secure account creation and authentication
- **Room Browsing**: View available rooms with filters by type and price
- **Room Booking**: Book rooms with check-in/check-out dates
- **Booking Management**: View, cancel, and manage bookings
- **Payment Processing**: Make payments for confirmed bookings (demo mode)
- **Profile Management**: Update personal information and emergency contacts
- **Dashboard**: Overview of bookings, payments, and quick actions

### For Administrators:
- **Admin Dashboard**: Comprehensive overview with statistics and charts
- **Room Management**: Add, edit, and manage room inventory
- **Student Management**: View and manage student accounts
- **Booking Management**: Review, confirm, and manage all bookings
- **Payment Tracking**: Monitor payment status and history
- **Maintenance Management**: Track room maintenance requests
- **Reports & Analytics**: Generate reports and view analytics

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Styling**: Custom CSS with responsive design
- **Charts**: Chart.js for data visualization
- **Icons**: Font Awesome 6.0

## Installation & Setup

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Step 1: Download and Setup Files
1. Clone or download this repository to your web server directory
2. Ensure all files are in the correct structure:
   ```
   hostel-management/
   ├── index.html
   ├── css/
   │   ├── style.css
   │   ├── admin.css
   │   └── user.css
   ├── js/
   │   ├── script.js
   │   └── user.js
   ├── php/
   │   ├── config.php
   │   ├── setup_database.php
   │   ├── login.php
   │   ├── register.php
   │   ├── logout.php
   │   ├── book_room.php
   │   ├── manage_booking.php
   │   ├── update_profile.php
   │   └── process_payment.php
   ├── admin/
   │   └── dashboard.php
   ├── user/
   │   └── dashboard.php
   └── README.md
   ```

### Step 2: Database Configuration
1. Open `php/config.php` and update the database configuration:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('DB_NAME', 'hostel_management');
   ```

### Step 3: Database Setup
1. Navigate to `http://your-domain/php/setup_database.php` in your browser
2. This will create the database and all required tables
3. Sample data including rooms and admin account will be inserted

### Step 4: Default Admin Account
After running the database setup, you can login with:
- **Username**: admin
- **Password**: admin123

**Important**: Change the default admin password after first login!

## Usage

### Getting Started
1. Open `index.html` in your web browser
2. Choose between Admin Login or Student Login
3. For students: Register a new account or login with existing credentials
4. For admins: Use the default admin credentials provided above

### Student Workflow
1. **Register**: Create a new student account
2. **Browse Rooms**: View available rooms and filter by preferences
3. **Book Room**: Select a room and choose check-in/check-out dates
4. **Make Payment**: Pay for confirmed bookings (demo mode)
5. **Manage Profile**: Update personal and emergency contact information

### Admin Workflow
1. **Dashboard**: View system overview and statistics
2. **Manage Rooms**: Add new rooms or update existing ones
3. **Review Bookings**: Confirm or reject student booking requests
4. **Monitor Payments**: Track payment status and history
5. **Generate Reports**: Create reports for analysis

## Database Schema

### Main Tables:
- **users**: Student account information
- **admins**: Administrator account information
- **rooms**: Room inventory and details
- **bookings**: Room booking records
- **payments**: Payment transaction records
- **maintenance**: Room maintenance requests

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention using prepared statements
- XSS protection with input sanitization
- Session management with secure configurations
- CSRF protection considerations
- Input validation on both client and server side

## Responsive Design

The system is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- Various screen sizes and orientations

## Browser Compatibility

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

## Demo Features

### Payment Processing
The payment system is in demo mode and doesn't process real transactions. In a production environment, you would integrate with payment gateways like:
- Stripe
- PayPal
- Razorpay
- Square

### Email Notifications
Email functions are commented out but can be enabled by:
1. Configuring SMTP settings
2. Uncommenting email functions in PHP files
3. Installing PHPMailer or similar library

## Customization

### Styling
- Modify `css/style.css` for main page styling
- Modify `css/admin.css` for admin dashboard styling
- Modify `css/user.css` for user dashboard styling

### Functionality
- Add new features by creating additional PHP files
- Extend database schema as needed
- Customize validation rules in JavaScript and PHP files

## Troubleshooting

### Common Issues:
1. **Database Connection Error**: Check database credentials in `config.php`
2. **Permission Denied**: Ensure web server has read/write permissions
3. **Session Issues**: Check PHP session configuration
4. **JavaScript Errors**: Check browser console for detailed error messages

### Debug Mode:
Enable debug mode by setting in `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support and questions:
- Create an issue in the repository
- Check the troubleshooting section
- Review the code comments for implementation details

## Future Enhancements

Potential features for future versions:
- Real payment gateway integration
- Email notification system
- Advanced reporting and analytics
- Mobile app companion
- Multi-language support
- Advanced room allocation algorithms
- Integration with external systems

---

**Note**: This is a demonstration project. For production use, additional security measures, testing, and optimizations should be implemented.
