# SalonPro - Salon Management System

A complete, modern, and feature-rich Salon Management System built with PHP, MySQL, Bootstrap 5, and JavaScript.

![SalonPro](https://via.placeholder.com/1200x400/8b5cf6/ffffff?text=SalonPro+Management+System)

## Features

### Core Modules

- **Authentication System**
  - Login / Register / Logout
  - Role-based access control (Admin, Receptionist, Stylist)
  - Secure password hashing
  - CSRF protection

- **Dashboard**
  - Real-time statistics
  - Today's appointments
  - Revenue overview with charts
  - Low stock alerts
  - Quick actions

- **Appointment Management**
  - Book appointments with time slot selection
  - Prevent double booking
  - Reschedule / Cancel appointments
  - Status tracking (Pending, Confirmed, Completed, Cancelled)
  - Calendar view

- **Client Management**
  - Add / Edit / Delete clients
  - Search functionality
  - Client history and preferences
  - Visit tracking

- **Services Management**
  - Add services with price and duration
  - Category organization
  - Enable/Disable services

- **Staff Management**
  - Staff profiles
  - Service assignments
  - Commission tracking
  - Schedule management

- **Inventory Management**
  - Track products
  - Low stock alerts
  - Transaction history
  - Supplier management

- **Payment System**
  - Record payments
  - Multiple payment methods
  - Invoice generation (HTML/Print)

- **Reports & Analytics**
  - Daily / Monthly revenue reports
  - Popular services analysis
  - Peak hours statistics
  - Staff performance reports
  - Export to CSV

### UI/UX Features

- Modern, clean, and responsive design
- Smooth animations and transitions
- Dark mode toggle
- Mobile-friendly layout
- Interactive charts (Chart.js)
- Bootstrap 5 components

## Tech Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP (Core PHP)
- **Database**: MySQL
- **Libraries**: Chart.js, AOS Animations, Bootstrap Icons

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP stack (for local development)

## Installation

### Step 1: Clone or Download

Download the project files and place them in your web server's root directory:

```
For XAMPP: C:\xampp\htdocs\Saloon Management System\
For WAMP: C:\wamp\www\Saloon Management System\
For LAMP: /var/www/html/salon-management-system/
```

### Step 2: Create Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click on "Import" tab
3. Select the database SQL file: `database/salon_db.sql`
4. Click "Go" to import the database

Or run this command in MySQL:
```sql
source /path/to/database/salon_db.sql
```

### Step 3: Configure Database Connection

Open `config/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'salon_management');
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', '');          // Your MySQL password
```

### Step 4: Configure Base URL

Update the application URL in `config/config.php`:

```php
define('APP_URL', 'http://localhost/Saloon Management System');
```

### Step 5: Set Folder Permissions

Ensure the following folders are writable:
```bash
chmod 755 assets/images/
chmod 755 assets/images/avatars/
```

### Step 6: Access the Application

Open your browser and navigate to:
```
http://localhost/Saloon Management System/
```

## Default Login Credentials

### Admin Account
- **Email**: admin@salon.com
- **Password**: admin123

### Receptionist Account
- **Email**: receptionist@salon.com
- **Password**: recep123

### Stylist Account
- **Email**: stylist@salon.com
- **Password**: stylist123

## Project Structure

```
salon-management-system/
|-- assets/
|   |-- css/
|   |   |-- style.css          # Main stylesheet
|   |-- js/
|   |   |-- main.js            # Main JavaScript file
|   |-- images/
|       |-- avatars/           # User avatars
|-- classes/
|   |-- Appointment.php        # Appointment class
|   |-- Client.php             # Client class
|   |-- Inventory.php          # Inventory class
|   |-- Notification.php       # Notification class
|   |-- Payment.php            # Payment class
|   |-- Report.php             # Report class
|   |-- Service.php            # Service class
|   |-- Staff.php              # Staff class
|   |-- User.php               # User class
|-- config/
|   |-- config.php             # Configuration file
|   |-- database.php           # Database connection
|-- database/
|   |-- salon_db.sql           # Database schema
|-- dashboard/
|   |-- appointments/          # Appointment management
|   |-- clients/               # Client management
|   |-- inventory/             # Inventory management
|   |-- payments/              # Payment management
|   |-- reports/               # Reports and analytics
|   |-- services/              # Service management
|   |-- staff/                 # Staff management
|   |-- users/                 # User management
|   |-- includes/
|       |-- sidebar.php        # Sidebar navigation
|       |-- topbar.php         # Top navigation bar
|-- includes/
|   |-- invoice_template.php   # Invoice template
|-- index.php                  # Landing page
|-- login.php                  # Login page
|-- register.php               # Registration page
|-- logout.php                 # Logout handler
|-- README.md                  # This file
```

## User Roles & Permissions

### Admin
- Full access to all features
- User management
- System settings
- View all reports

### Receptionist
- Manage appointments
- Manage clients
- View services
- Process payments
- View inventory

### Stylist
- View own appointments
- View client information
- Update appointment status

## API Endpoints (AJAX)

### Search Clients
```
GET /dashboard/appointments/ajax/search-clients.php?q={query}
```

### Get Available Time Slots
```
GET /dashboard/appointments/ajax/available-slots.php?staff_id={id}&date={date}&duration={minutes}
```

## Customization

### Changing Theme Colors

Edit the CSS variables in `assets/css/style.css`:

```css
:root {
    --primary-color: #8b5cf6;
    --primary-dark: #7c3aed;
    --secondary-color: #f59e0b;
    /* ... other colors */
}
```

### Adding New Services

Navigate to Dashboard > Services > Add Service

### Modifying Working Hours

Update the `working_hours` table in the database or use the settings page.

## Troubleshooting

### Database Connection Error
- Verify database credentials in `config/config.php`
- Ensure MySQL service is running
- Check if database exists

### Page Not Found (404)
- Check the URL in browser
- Verify APP_URL in config.php
- Ensure mod_rewrite is enabled (for Apache)

### Styling Issues
- Clear browser cache
- Check if CSS files are loading
- Verify file paths

## Security Features

- Password hashing using bcrypt
- CSRF token protection
- SQL injection prevention (PDO prepared statements)
- XSS prevention (htmlspecialchars)
- Input validation and sanitization

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-source and available under the MIT License.

## Support

For support, email support@salonpro.com or create an issue in this repository.

## Credits

- **Bootstrap 5** - Frontend framework
- **Chart.js** - Charts library
- **Bootstrap Icons** - Icon library
- **AOS** - Animation library
- **Google Fonts** - Inter font family

---

Made with by SalonPro Team
