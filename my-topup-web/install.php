<?php
error_reporting(E_ALL);
$host = "127.0.0.1";
$user = "root";
$pass = "root";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Create DB
$conn->query("CREATE DATABASE IF NOT EXISTS apex_topup_db");
$conn->select_db("apex_topup_db");

// SQL Schema
$sql = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255),
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    type VARCHAR(50) DEFAULT 'uid', 
    description TEXT,
    image VARCHAR(255),
    status INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cat_id INT,
    name VARCHAR(100),
    price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    game_name VARCHAR(100),
    product_name VARCHAR(100),
    amount DECIMAL(10,2),
    inputs TEXT,
    payment_method VARCHAR(50),
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) DEFAULT 'APEX TOP UP',
    currency VARCHAR(10) DEFAULT '₹',
    whatsapp_link VARCHAR(255) DEFAULT 'https://whatsapp.com/channel/0029VbCGIsl42DchOF6hLZ2i',
    support_link VARCHAR(255) DEFAULT '#',
    marquee_text VARCHAR(255) DEFAULT 'Welcome to Apex Top Up - Instant Delivery!',
    upi_id VARCHAR(100) DEFAULT '7085630147@nyes'
);

CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    logo VARCHAR(255),
    upi_id VARCHAR(100),
    description TEXT
);
";

// Execute Multi Query
if ($conn->multi_query($sql)) {
    do { if ($res = $conn->store_result()) $res->free(); } while ($conn->more_results() && $conn->next_result());
    
    // Insert Default Admin
    $pass = "Macmilan123"; // Plain text as requested or use password_hash if preferred, sticking to simple logic for request
    $conn->query("INSERT IGNORE INTO admin (id, username, password) VALUES (1, 'Macmilan', '$pass')");
    
    // Insert Default Settings
    $conn->query("INSERT IGNORE INTO settings (id) VALUES (1)");

    echo "<h1 style='color:green; text-align:center; font-family:sans-serif;'>Installation Successful!</h1>";
    echo "<center><a href='index.php'>Go to Home</a> | <a href='mraiprime/login.php'>Go to Admin</a></center>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>