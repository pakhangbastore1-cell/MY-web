<?php
// config.php
// DATABASE CONNECTION SETTINGS
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // Default password for Awebserver. If empty, use ""
$dbname = "apex_topup_db";

// Create Connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    // Check if we are incorrectly inside the admin folder looking for config
    if (strpos($_SERVER['SCRIPT_NAME'], 'install.php') === false) {
        die("<h3>Database Connection Failed</h3><p>Error: " . $conn->connect_error . "</p><p>Please make sure you have run <b>install.php</b>.</p>");
    }
}

// ====================================================
//  👇 THIS FUNCTION WAS MISSING OR NOT LOADED 👇
// ====================================================

if (!function_exists('getSetting')) {
    function getSetting($conn, $key) {
        // Default values to prevent errors if DB is empty
        $defaults = [
            'site_name' => 'APEX TOP UP',
            'currency' => '₹',
            'marquee_text' => 'Welcome to Apex Top Up',
            'whatsapp_link' => '#',
            'support_link' => '#',
            'upi_id' => 'admin@upi'
        ];

        // Try to fetch from database
        if ($conn) {
            $result = $conn->query("SELECT $key FROM settings LIMIT 1");
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if (!empty($row[$key])) {
                    return $row[$key];
                }
            }
        }

        // Return default if DB fails or value is empty
        return isset($defaults[$key]) ? $defaults[$key] : '';
    }
}
?>