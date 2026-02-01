<?php
// 1. API HANDLER (Handles submission silently)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    include 'config.php';
    header('Content-Type: application/json');
    error_reporting(0); // Supress errors to keep JSON clean

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Session Expired. Login again.']);
        exit;
    }

    $uid = $_SESSION['user_id'];
    $amt = $_POST['amount'];
    $trx = $_POST['trx_id'];
    $type = $_POST['type']; // 'wallet' or 'direct'
    $order_ref = "PAY" . rand(100000, 999999);

    if (empty($trx) || strlen($trx) < 8) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Transaction ID']);
        exit;
    }

    // Logic for Wallet vs Direct
    if ($type == 'direct') {
        $gid = $_POST['game_id'];
        $pack = $_POST['pack'];
        $inputs = $_POST['inputs'] . " (TRX:$trx)";
        
        // Fetch Game Name
        $gname = $conn->query("SELECT name FROM categories WHERE id=$gid")->fetch_assoc()['name'] ?? 'Unknown';

        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_id, game_name, product_name, amount, inputs, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, 'UPI', 'pending')");
        $stmt->bind_param("isssds", $uid, $order_ref, $gname, $pack, $amt, $inputs);
    } else {
        // Wallet Topup
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_id, game_name, product_name, amount, inputs, payment_method, status) VALUES (?, ?, 'Wallet Topup', 'Balance', ?, ?, 'UPI', 'pending')");
        $stmt->bind_param("isds", $uid, $order_ref, $amt, $trx);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database Error']);
    }
    exit;
}

// 2. HTML VIEW
include 'common/header.php';
if (!$user_logged) { echo "<script>window.location='login.php'</script>"; exit; }

$amount = $_GET['amount'] ?? 0;
$type = $_GET['type'] ?? 'wallet';
$upi_id = getSetting($conn, 'upi_id');

// Pass extra params if Direct Buy
$game_id = $_GET['game_id'] ?? '';
$pack = $_GET['pack'] ?? '';
$uid_input = $_GET['uid'] ?? '';
$zone = $_GET['zone'] ?? '';
$inputs = "ID:$uid_input Zone:$zone";

$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode("upi://pay?pa=$upi_id&pn=ApexGame&am=$amount&cu=INR");
?>

<style>
    /* Custom Animations */
    @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
    .animate-float { animation: float 4s ease-in-out infinite; }
    
    @keyframes checkmark { 0% { stroke-dashoffset: 100; } 100% { stroke-dashoffset: 0; } }
    .animate-check { stroke-dasharray: 100; stroke-dashoffset: 100; animation: checkmark 1s ease-in-out forwards; }
    
    @keyframes popIn { 0% { transform: scale(0.5); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
    .animate-pop { animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
</style>

<div class="p-6 pb-24 text-center max-w-md mx-auto">
    
    <!-- Title Section -->
    <div class="mb-6 fade-in">
        <h2 class="text-xl font-bold text-white mb-1">Make Payment</h2>
        <div class="inline-block bg-purple-900/30 border border-purple-500/30 px-4 py-1 rounded-full">
            <p class="text-purple-400 text-sm font-mono">Amount: <span class="font-bold text-white"><?php echo $currency.$amount; ?></span></p>
        </div>
    </div>

    <!-- QR Card -->
    <div class="bg-white p-4 rounded-3xl inline-block shadow-2xl mb-6 relative group animate-float border-4 border-slate-800">
        <img src="<?php echo $qr_url; ?>" class="w-64 h-64 mx-auto object-contain">
        
        <a href="<?php echo $qr_url; ?>" download="Apex_QR.png" class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-full">
             <button class="bg-blue-600 text-white px-6 py-2 rounded-xl text-xs font-bold shadow-lg hover:bg-blue-500 transition border-4 border-slate-900">
                 <i class="fa-solid fa-download mr-1"></i> Download QR
             </button>
        </a>
    </div>

    <!-- UPI Copy Section -->
    <div class="bg-slate-800 p-4 rounded-2xl flex justify-between items-center mb-8 border border-slate-700 shadow-lg slide-up">
        <div class="text-left">
            <div class="text-[10px] text-gray-500 uppercase tracking-widest mb-1">Pay to UPI ID</div>
            <span class="font-mono text-yellow-400 text-sm font-bold tracking-wide" id="upi-text"><?php echo $upi_id; ?></span>
        </div>
        <button onclick="copyUPI()" class="bg-purple-600/20 text-purple-400 px-4 py-2 rounded-xl text-xs font-bold hover:bg-purple-600 hover:text-white transition active:scale-95 border border-purple-500/30">
            COPY
        </button>
    </div>

    <!-- Payment Form -->
    <form id="paymentForm" class="space-y-5 text-left slide-up" style="animation-delay: 0.1s;">
        <input type="hidden" name="amount" value="<?php echo $amount; ?>">
        <input type="hidden" name="type" value="<?php echo $type; ?>">
        
        <!-- Extra data for direct buy -->
        <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">
        <input type="hidden" name="pack" value="<?php echo $pack; ?>">
        <input type="hidden" name="inputs" value="<?php echo $inputs; ?>">

        <div>
            <label class="text-xs text-gray-400 block mb-2 ml-1 uppercase font-bold">Step 2: Enter Transaction ID (UTR)</label>
            <input type="number" id="trx_id" name="trx_id" required placeholder="Example: 403819228491" class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 text-white font-mono text-lg transition-all shadow-inner">
            <p class="text-[10px] text-gray-500 mt-2 ml-1"><i class="fa-solid fa-circle-info"></i> Paste the 12-digit UTR from your payment app.</p>
        </div>
        
        <button type="submit" id="payBtn" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 py-4 rounded-2xl font-bold shadow-lg shadow-green-500/20 text-white text-lg hover:scale-[1.02] active:scale-95 transition-all flex justify-center items-center gap-2">
            <span>Submit Payment</span> <i class="fa-solid fa-arrow-right"></i>
        </button>
    </form>
</div>

<!-- SUCCESS POPUP MODAL -->
<div id="successModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-md hidden transition-opacity">
    <div class="bg-slate-800 p-8 rounded-3xl shadow-2xl text-center max-w-sm w-10/12 border border-slate-700 animate-pop">
        
        <!-- Animated Checkmark -->
        <div class="w-20 h-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-[0_0_20px_rgba(34,197,94,0.4)]">
            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" class="animate-check"></path>
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-white mb-2">Request Submitted!</h2>
        <p class="text-gray-400 text-sm mb-6">Your payment is being verified. Please wait for approval.</p>
        
        <div class="w-full bg-slate-700 rounded-full h-1.5 mb-2 overflow-hidden">
            <div class="bg-green-500 h-1.5 rounded-full animate-[width_2s_ease-in-out_forwards]" style="width: 0%; animation-name: loadingBar;"></div>
        </div>
        <p class="text-xs text-gray-500">Redirecting...</p>
    </div>
</div>

<style>
    @keyframes loadingBar { from { width: 0%; } to { width: 100%; } }
</style>

<script>
    function copyUPI() {
        navigator.clipboard.writeText('<?php echo $upi_id; ?>');
        const btn = document.querySelector('button[onclick="copyUPI()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> COPIED';
        btn.classList.add('bg-green-500/20', 'text-green-400');
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('bg-green-500/20', 'text-green-400');
        }, 2000);
    }

    // AJAX Form Submission
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('payBtn');
        const originalContent = btn.innerHTML;
        const trx = document.getElementById('trx_id').value;

        if(trx.length < 6) {
            alert("Please enter a valid Transaction ID");
            return;
        }

        // Loading State
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xl"></i>';
        btn.disabled = true;

        const formData = new FormData(this);

        fetch('instantpay.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                // Show Success Modal
                document.getElementById('successModal').classList.remove('hidden');
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = 'order.php';
                }, 2000);
            } else {
                alert(data.message || 'Something went wrong');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Connection Error');
            btn.innerHTML = originalContent;
            btn.disabled = false;
        });
    });
</script>

<?php include 'common/bottom.php'; ?>