<?php
include 'common/header.php';

// Redirect if not logged in
if(!$user_logged) { echo "<script>window.location='login.php'</script>"; exit; }

// =========================================================
// 🔧 SELF-REPAIR: Ensure Database Table is Correct
// =========================================================
$check_cols = $conn->query("SHOW COLUMNS FROM orders");
$cols = [];
while($c = $check_cols->fetch_assoc()) { $cols[] = $c['Field']; }

// Add 'product_name' if missing
if(!in_array('product_name', $cols)) { $conn->query("ALTER TABLE orders ADD COLUMN product_name VARCHAR(100) AFTER game_name"); }
// Add 'inputs' if missing
if(!in_array('inputs', $cols)) { $conn->query("ALTER TABLE orders ADD COLUMN inputs TEXT AFTER amount"); }
// Add 'payment_method' if missing
if(!in_array('payment_method', $cols)) { $conn->query("ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT 'Wallet' AFTER inputs"); }

// =========================================================
// 🚀 PROCESS PAYMENT
// =========================================================

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $amt = $_POST['amount'];
    $trx = $_POST['trx_id'];
    $type = $_POST['type'] ?? 'topup'; // 'topup' or 'purchase'

    if ($type === 'purchase') {
        // --- CASE 1: DIRECT GAME PURCHASE VIA UPI ---
        $game_id = $_POST['game_id'];
        $pack_name = $_POST['pack_name'];
        $uid = $_POST['uid'];
        $zone = $_POST['zone'] ?? '';
        
        // Fetch Game Name safely
        $gname = "Unknown Game";
        $gq = $conn->query("SELECT name FROM categories WHERE id=" . intval($game_id));
        if($gq && $gq->num_rows > 0) {
            $gname = $gq->fetch_assoc()['name'];
        }

        // Format Inputs for Display
        $inputs = "ID: $uid" . ($zone ? " | Zone: $zone" : "") . " | UTR: $trx";

        // Prepare SQL
        $sql = "INSERT INTO orders (user_id, game_name, product_name, amount, inputs, payment_method, status) VALUES (?, ?, ?, ?, ?, 'UPI', 'pending')";
        $stmt = $conn->prepare($sql);

        if(!$stmt) {
            die("<div class='p-4 text-red-500'>Error Preparing Purchase: " . $conn->error . "</div>");
        }

        // Bind Params: i=int, s=string, s=string, d=double, s=string
        $stmt->bind_param("issds", $_SESSION['user_id'], $gname, $pack_name, $amt, $inputs);
        
        if($stmt->execute()) {
            echo "<script>alert('Order Placed Successfully! Admin will verify Payment.'); window.location='order.php';</script>";
            exit;
        } else {
            die("Execute Failed: " . $stmt->error);
        }

    } else {
        // --- CASE 2: WALLET TOPUP VIA UPI ---
        
        // Prepare SQL
        $sql = "INSERT INTO orders (user_id, game_name, product_name, amount, inputs, payment_method, status) VALUES (?, 'Wallet Topup', 'Balance', ?, ?, 'UPI', 'pending')";
        $stmt = $conn->prepare($sql);

        if(!$stmt) {
            die("<div class='p-4 text-red-500'>Error Preparing Topup: " . $conn->error . "</div>");
        }

        // Bind Params: i=int, d=double, s=string
        // FIXED: Previous code had 'idss' which caused the crash
        $stmt->bind_param("ids", $_SESSION['user_id'], $amt, $trx);
        
        if($stmt->execute()) {
            echo "<script>alert('Deposit Request Submitted! Wait for approval.'); window.location='profile.php';</script>";
            exit;
        } else {
            die("Execute Failed: " . $stmt->error);
        }
    }
}
?>

<!-- =========================================================
     👀 VIEW: MANUAL AMOUNT ENTRY
     ========================================================= -->
<div class="p-4 pb-24">
    <div class="max-w-md mx-auto">
        <h2 class="text-xl font-bold mb-4 text-white">Add Money to Wallet</h2>
        
        <form action="instantpay.php" method="GET" class="space-y-4">
            <input type="hidden" name="type" value="topup">
            
            <div class="relative">
                <span class="absolute left-4 top-4 text-gray-400 font-bold">₹</span>
                <input type="number" name="amount" placeholder="Enter Amount" required class="w-full bg-slate-800 text-white p-4 pl-10 rounded-2xl text-xl font-bold border border-slate-700 focus:border-purple-500 outline-none transition-all">
            </div>
            
            <div class="flex gap-2">
                <button type="button" onclick="document.querySelector('input[name=amount]').value=100" class="flex-1 bg-slate-800 border border-slate-700 hover:border-purple-500 hover:bg-slate-700 py-3 rounded-xl text-sm text-gray-300 font-semibold transition">₹100</button>
                <button type="button" onclick="document.querySelector('input[name=amount]').value=500" class="flex-1 bg-slate-800 border border-slate-700 hover:border-purple-500 hover:bg-slate-700 py-3 rounded-xl text-sm text-gray-300 font-semibold transition">₹500</button>
                <button type="button" onclick="document.querySelector('input[name=amount]').value=1000" class="flex-1 bg-slate-800 border border-slate-700 hover:border-purple-500 hover:bg-slate-700 py-3 rounded-xl text-sm text-gray-300 font-semibold transition">₹1000</button>
            </div>
            
            <button class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-4 rounded-2xl font-bold text-lg shadow-lg shadow-purple-500/30 text-white active:scale-95 transition-transform flex items-center justify-center gap-2">
                Proceed to Pay <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>
        
        <div class="mt-8">
            <h3 class="font-bold mb-3 text-white flex items-center gap-2">
                <i class="fa-brands fa-youtube text-red-500"></i> How to Add Money?
            </h3>
            <div class="bg-slate-800 rounded-2xl overflow-hidden aspect-video flex items-center justify-center border border-slate-700 group cursor-pointer relative">
                <!-- Replace video URL in settings or hardcode here -->
                <div class="absolute inset-0 bg-black/50 group-hover:bg-black/30 transition"></div>
                <i class="fa-solid fa-play-circle text-5xl text-white/80 group-hover:text-white group-hover:scale-110 transition-transform z-10"></i>
                <img src="https://img.youtube.com/vi/dQw4w9WgXcQ/maxresdefault.jpg" class="absolute inset-0 w-full h-full object-cover -z-10 opacity-50">
            </div>
        </div>
    </div>
</div>

<?php include 'common/bottom.php'; ?>