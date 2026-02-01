<?php
include 'config.php';
echo "<body style='background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding-top:50px;'>";

// Reset Admin
$conn->query("DELETE FROM admin"); // Clear old admins
$conn->query("ALTER TABLE admin AUTO_INCREMENT = 1"); // Reset ID

$u = "Macmilan";
$p = "Macmilan123";

// Insert Safely
$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $u, $p);

if($stmt->execute()) {
    echo "<h1 style='color:#4ade80'>✅ Admin Reset Successful</h1>";
    echo "<div style='background:#1e293b; display:inline-block; padding:20px; border-radius:10px; border:1px solid #334155;'>";
    echo "<p><b>Username:</b> Macmilan</p>";
    echo "<p><b>Password:</b> Macmilan123</p>";
    echo "</div><br><br>";
    echo "<a href='mraiprime/login.php' style='background:#9333ea; color:white; padding:12px 25px; text-decoration:none; border-radius:8px; font-weight:bold;'>Login Now</a>";
} else {
    echo "<h1 style='color:red'>❌ Error</h1>";
    echo "<p>".$conn->error."</p>";
}
echo "</body>";
?>