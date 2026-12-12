# QueueLess Lite – Smart Queue Management System

A web-based queue management system designed for clinics and service centres. It helps customers book tokens and track their queue position while administrators manage the daily queue.

## Live Demo

**Live Website:** https://queueless-lite.onrender.com

Note: The free hosting service may take around 50 seconds or more to start after a period of inactivity.

## Features
- Responsive design for desktop and mobile devices

### Customer
- Customer registration and login
- Secure password hashing
- Daily token booking
- View current token and queue position
- Token history
- Cancel waiting tokens

### Admin
- Admin login
- View today's queue
- View queue summary and counts
- Call the next patient
- Mark patients as completed
- Cancel waiting tokens

## Project Screenshots

### 1. Home Page
![QueueLess Lite Home Page](assets/images/01-home.png)

### 2. Customer Dashboard
![Customer Dashboard](assets/images/02-customer-dashboard.png)

### 3. Admin Dashboard
![Admin Dashboard](assets/images/03-admin-dashboard.png)

### 4. Token Booking
![Token Booking](assets/images/04-token-booking.png)

### 5. Token History
![Token History](assets/images/05-token-history.png)

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- TiDB Cloud
- Render

## Installation

1. Install XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create a database named `queueless`.
6. Import `queueless_database.sql`.
7. Copy `config/database.example.php` to `config/database.php` and configure your local database credentials.
8. Open `http://localhost/queueless/` in your browser.

## Project Structure

- `admin/` – Admin pages
- `customer/` – Customer pages
- `config/` – Database configuration
- `includes/` – Authentication files
- `assets/` – CSS, JavaScript and images

## Security

- Password hashing
- PDO prepared statements
- Session-based authentication
- Role-based access control
- CSRF protection for token actions

## Developer

Raghavendra

## Project Type

BCA Personal Portfolio Project