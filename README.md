
# QueueLess Lite – Smart Queue Management System

A web-based queue management system designed for clinics and service centres. It helps customers book tokens and track their queue position while administrators manage the daily queue.

## Features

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

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

## Installation

1. Install XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create a database named `queueless`.
6. Import the provided database SQL file.
7. Configure `config/database.php` with your local database credentials.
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

BCA Final Year Project
