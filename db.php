<?php
$host = "localhost";
$user = "root";
$password = "";
$dbName = "hotel_management_db";

// Step 1: Connect to MySQL
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 2: Create Database
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbName");

// Step 3: Select the Database
mysqli_select_db($conn, $dbName);

// Step 4: Create Tables

// Admin Table for Authentication
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
)");

// Rooms Table - Column renamed from 'room_type' to 'type' to fix your errors
$conn->query("CREATE TABLE IF NOT EXISTS rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) UNIQUE,
    type VARCHAR(50), 
    price DECIMAL(10,2),
    status ENUM('Available','Booked') DEFAULT 'Available'
)");

// Bookings Table for User Information
$conn->query("CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    room_number VARCHAR(20),
    payment_type VARCHAR(50),
    amount_paid DECIMAL(10,2),
    method VARCHAR(50)
)");
?>