<?php
// Prevent any HTML output
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

session_start();
include 'config.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please Login First']);
    exit();
}

// 2. Get Inputs
$game_id = $_POST['game_id'] ?? 0;
$pack = $_POST['pack_name'] ?? '';
$price = floatval($_POST['price'] ?? 0);
$uid_input = $_POST['uid'] ?? '';
$zone = $_POST['zone'] ?? '';
$inputs = "ID: $uid_input " . ($zone ? "Zone: $zone" : "");
$order_ref = rand(100000, 999999); // Short Order ID

// 3. Start Transaction (Safety Lock)
$conn->begin_transaction();

try {
    $uid = $_SESSION['user_id'];
    
    // Lock user row for update
    $u_q = $conn->query("SELECT balance FROM users WHERE id = $uid FOR UPDATE");
    $u = $u_q->fetch_assoc();

    if ($u['balance'] >= $price) {
        // A. Deduct Balance
        $new_bal = $u['balance'] - $price;
        $conn->query("UPDATE users SET balance = $new_bal WHERE id = $uid");
        
        // B. Get Game Name
        $gname_q = $conn->query("SELECT name FROM categories WHERE id=$game_id");
        $gname = ($gname_q->num_rows > 0) ? $gname_q->fetch_assoc()['name'] : 'Unknown Game';
        
        // C. Create Order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_id, game_name, product_name, amount, inputs, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, 'Wallet', 'pending')");
        $stmt->bind_param("isssds", $uid, $order_ref, $gname, $pack, $price, $inputs);
        
        if ($stmt->execute()) {
            $conn->commit(); // ✅ Success: Save everything
            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception("Order Save Failed");
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Insufficient Balance']);
    }
} catch (Exception $e) {
    $conn->rollback(); // ❌ Error: Undo balance deduction
    echo json_encode(['status' => 'error', 'message' => 'System Error: ' . $e->getMessage()]);
}
exit();
?>