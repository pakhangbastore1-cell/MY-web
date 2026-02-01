<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';

echo "<body style='background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding-top:50px;'>";
echo "<h1>🔧 Database Repair Tool</h1>";

// 1. Check/Create Categories Table
$sql_cat = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    type VARCHAR(50) DEFAULT 'uid',
    description TEXT,
    image VARCHAR(255),
    status INT DEFAULT 1
)";

if($conn->query($sql_cat)) {
    echo "<p>✅ Categories table checked.</p>";
} else {
    echo "<p style='color:red'>❌ Error creating categories: " . $conn->error . "</p>";
}

// 2. Check for missing 'status' column (The main cause of your error)
$check = $conn->query("SHOW COLUMNS FROM categories LIKE 'status'");
if($check && $check->num_rows == 0) {
    $conn->query("ALTER TABLE categories ADD COLUMN status INT DEFAULT 1");
    echo "<p>✅ Fixed: Added missing 'status' column.</p>";
}

// 3. Create Sliders Table if missing
$conn->query("CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255),
    link VARCHAR(255)
)");

echo "<br><br>";
echo "<a href='index.php' style='background:#9333ea; color:white; padding:15px 30px; text-decoration:none; border-radius:10px; font-weight:bold;'>Go Back to Home</a>";
echo "</body>";
?>