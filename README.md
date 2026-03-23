# DriveEasy — Car Rental Agency Web App

A beginner-friendly PHP + MySQL car rental application.

---

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- A local server (XAMPP, WAMP, MAMP, or Laragon recommended)

---

## Setup Instructions

### 1. Place the project folder
Copy the `car_rental` folder into your server's root directory:
- **XAMPP**: `C:/xampp/htdocs/car_rental`
- **WAMP**: `C:/wamp64/www/car_rental`
- **MAMP (Mac)**: `/Applications/MAMP/htdocs/car_rental`

### 2. Set up the database
1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`)
2. Click **Import**
3. Select the `database.sql` file from this project
4. Click **Go** — this creates the database and tables with sample data

### 3. Update database credentials
Open `includes/db.php` and update these lines if needed:
```php
define('DB_USER', 'root');   // Your MySQL username
define('DB_PASS', '');       // Your MySQL password
```

### 4. Run the app
Open your browser and go to:
```
http://localhost/car_rental/
```

---

## Sample Login Credentials

### Customer
- Email: `rahul@example.com`
- Password: `password` *(Note: uses Laravel's default hash — you may need to register a fresh account)*

> **Recommended**: Register a new account using the Register page instead.

### Agency
- Email: `quickdrive@example.com`
- Password: `password` *(same note as above)*

> **Recommended**: Register a new agency using the Register Agency page instead.

---

## Project Structure

```
car_rental/
├── index.php                  # Available cars page (public)
├── login.php                  # Login page (customer + agency)
├── register_customer.php      # Customer registration
├── register_agency.php        # Agency registration
├── logout.php                 # Logout handler
├── database.sql               # Database schema + sample data
│
├── includes/
│   ├── db.php                 # Database connection
│   ├── auth.php               # Session & auth helper functions
│   ├── header.php             # Shared HTML header + navbar
│   └── footer.php             # Shared HTML footer
│
├── agency/
│   ├── add_car.php            # Add / Edit car (agency only)
│   └── booked_cars.php        # View all bookings (agency only)
│
├── customer/
│   └── book_car.php           # Book a car handler (customer only)
│
├── css/
│   └── style.css              # Custom styles
│
└── js/
    └── main.js                # Custom JavaScript
```

---

## Features

### For Customers
- Register / Login
- Browse all available cars (without logging in too)
- Book a car by selecting start date and number of days
- Auto-calculated total cost shown before booking

### For Agencies
- Register / Login
- Add new cars with: model, vehicle number, seating capacity, rent per day
- Edit existing car details
- View all bookings for their cars (customer name, phone, email, dates, total)

### Access Control
- Only agencies can add/edit cars
- Only customers can book cars
- Agencies cannot book cars
- Non-logged-in users are redirected to login when they try to book

---

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons
- **Backend**: Core PHP (procedural, no framework)
- **Database**: MySQL with prepared statements (SQL injection safe)
- **Fonts**: Google Fonts (Poppins)
