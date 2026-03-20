<?php
$host = 'localhost';
$dbname = 'barangay_booking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
$pdo->exec($create_db);

$create_tables = "
CREATE TABLE IF NOT EXISTS facilities_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    facility_type VARCHAR(50) NOT NULL,
    resident_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    date_booked DATE NOT NULL,
    time_slot VARCHAR(20) NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS certificate_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_type VARCHAR(50) NOT NULL,
    resident_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    purpose TEXT,
    status ENUM('pending', 'approved', 'completed') DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admin_users (username, password) VALUES ('admin', '" . password_hash('admin123', PASSWORD_DEFAULT) . "');
";

$pdo->exec($create_tables);
?>