<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include_once __DIR__ . '/../config.php';
$current_page = basename($_SERVER['PHP_SELF']);
$user_logged = isset($_SESSION['user_id']);
$user_balance = 0;

if($user_logged) {
    $uid = $_SESSION['user_id'];
    $ub = $conn->query("SELECT balance FROM users WHERE id=$uid");
    if($ub && $ub->num_rows > 0) $user_balance = $ub->fetch_assoc()['balance'];
}

$site_name = getSetting($conn, 'site_name');
$marquee = getSetting($conn, 'marquee_text');
$currency = getSetting($conn, 'currency');
$support_link = getSetting($conn, 'support_link');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $site_name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { -webkit-user-select: none; user-select: none; background-color: #0f172a; color: white; font-family: sans-serif; padding-bottom: 80px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .glass { background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .slide-up { animation: slideUp 0.4s ease-out forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-900 text-gray-100">

<!-- Header -->
<div class="fixed top-0 left-0 w-full z-50 glass shadow-lg transition-all duration-300">
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-xs py-1 text-white font-bold">
         <marquee scrollamount="5"><?php echo $marquee; ?></marquee>
    </div>
    <div class="flex justify-between items-center p-3">
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('sidebar').classList.remove('-translate-x-full')" class="text-xl px-1 active:scale-90 transition">
                <i class="fa-solid fa-bars"></i>
            </button>
            <a href="index.php" class="font-bold text-xl bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-500">
                <?php echo $site_name; ?>
            </a>
        </div>
        <div class="flex items-center gap-3">
            <?php if($user_logged): ?>
                <div class="flex items-center gap-1 bg-slate-800 px-3 py-1 rounded-full border border-slate-700 shadow-inner">
                    <i class="fa-solid fa-wallet text-yellow-400 text-xs"></i>
                    <span class="text-sm font-bold text-white"><?php echo $currency . number_format($user_balance, 0); ?></span>
                </div>
                <!-- UPDATED PROFILE ICON -->
                <a href="profile.php" class="relative">
                    <i class="fa-solid fa-circle-user text-3xl text-gray-300 hover:text-white transition"></i>
                </a>
            <?php else: ?>
                <a href="login.php" class="bg-purple-600 px-4 py-1.5 rounded-full text-xs font-bold shadow-lg shadow-purple-500/30">Login</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="h-24"></div>

<!-- Sidebar -->
<div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-slate-800 z-[60] transform -translate-x-full transition-transform duration-300 shadow-2xl border-r border-slate-700">
    <div class="p-5 flex justify-between items-center border-b border-slate-700">
        <span class="text-xl font-bold text-white">Menu</span>
        <button onclick="document.getElementById('sidebar').classList.add('-translate-x-full')">
            <i class="fa-solid fa-xmark text-xl text-gray-400"></i>
        </button>
    </div>
    <div class="p-4 space-y-2">
        <a href="index.php" class="block py-3 px-3 hover:bg-slate-700 rounded-xl flex items-center gap-3"><i class="fa-solid fa-home w-6 text-purple-500"></i> Home</a>
        <a href="mycode.php" class="block py-3 px-3 hover:bg-slate-700 rounded-xl flex items-center gap-3"><i class="fa-solid fa-trophy w-6 text-yellow-500"></i> Leaderboard</a>
        <a href="order.php" class="block py-3 px-3 hover:bg-slate-700 rounded-xl flex items-center gap-3"><i class="fa-solid fa-box w-6 text-blue-500"></i> My Orders</a>
        <a href="addmoney.php" class="block py-3 px-3 hover:bg-slate-700 rounded-xl flex items-center gap-3"><i class="fa-solid fa-wallet w-6 text-green-500"></i> Add Money</a>
        <a href="<?php echo $support_link; ?>" class="block py-3 px-3 hover:bg-slate-700 rounded-xl flex items-center gap-3"><i class="fa-brands fa-whatsapp w-6 text-green-400"></i> Support</a>
    </div>
</div>
<div onclick="document.getElementById('sidebar').classList.add('-translate-x-full')" id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-[55] hidden"></div>
<script>
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebar-overlay');
    new MutationObserver(() => ov.classList.toggle('hidden', sb.classList.contains('-translate-x-full'))).observe(sb, {attributes: true});
</script>