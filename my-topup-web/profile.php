<?php 
include 'common/header.php';
if(!$user_logged) { echo "<script>window.location='login.php'</script>"; exit; }

// Fetch User Data
$u = $conn->query("SELECT * FROM users WHERE id={$_SESSION['user_id']}")->fetch_assoc();

// Safe Stats Calculation
$total_orders = $conn->query("SELECT COUNT(*) FROM orders WHERE user_id={$u['id']}")->fetch_row()[0] ?? 0;
$spent_q = $conn->query("SELECT SUM(amount) FROM orders WHERE user_id={$u['id']} AND status='completed' AND game_name != 'Wallet Topup'");
$total_spent = ($spent_q) ? ($spent_q->fetch_row()[0] ?? 0) : 0;

// Avatar Initials
$initials = strtoupper(substr($u['name'], 0, 1));
?>

<div class="pb-24">
    
    <!-- 1. Profile Header with Glow Effect -->
    <div class="relative pt-10 pb-6 text-center overflow-hidden">
        <!-- Background Glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-64 bg-purple-600/20 blur-[80px] rounded-full pointer-events-none"></div>
        
        <div class="relative z-10">
            <div class="relative inline-block">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center text-3xl font-bold text-white border-4 border-slate-900 shadow-2xl">
                    <?php echo $initials; ?>
                </div>
                <div class="absolute bottom-0 right-0 bg-green-500 border-4 border-slate-900 w-6 h-6 rounded-full"></div>
            </div>
            
            <h1 class="text-2xl font-bold text-white mt-3 flex items-center justify-center gap-2">
                <?php echo htmlspecialchars($u['name']); ?>
                <i class="fa-solid fa-circle-check text-blue-400 text-sm"></i>
            </h1>
            <p class="text-gray-400 text-sm"><?php echo htmlspecialchars($u['email']); ?></p>
            <div class="mt-2 inline-block bg-slate-800/80 px-3 py-1 rounded-full border border-slate-700">
                <p class="text-xs text-gray-500 font-mono">UID: <?php echo $u['id']; ?></p>
            </div>
        </div>
    </div>

    <div class="px-5 space-y-6">

        <!-- 2. Premium Digital Card (Wallet) -->
        <div class="relative w-full aspect-[1.8/1] rounded-3xl overflow-hidden shadow-2xl transform transition hover:scale-[1.01]">
            <!-- Card Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900 via-violet-800 to-indigo-900"></div>
            <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 20px 20px;"></div>
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-2xl -mr-10 -mt-10"></div>

            <!-- Card Content -->
            <div class="relative p-6 h-full flex flex-col justify-between z-10">
                <div class="flex justify-between items-start">
                    <i class="fa-brands fa-cc-visa text-3xl text-white/80"></i>
                    <i class="fa-solid fa-wifi text-2xl text-white/50 rotate-90"></i>
                </div>

                <div>
                    <p class="text-indigo-200 text-xs font-medium tracking-wider uppercase mb-1">Total Balance</p>
                    <div class="flex items-center gap-2">
                        <h2 class="text-3xl font-bold text-white tracking-tight"><?php echo $currency . number_format($u['balance'], 2); ?></h2>
                    </div>
                </div>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[10px] text-indigo-300 uppercase tracking-widest">Card Holder</p>
                        <p class="text-sm font-semibold text-white uppercase tracking-wide"><?php echo htmlspecialchars($u['name']); ?></p>
                    </div>
                    <!-- Quick Add Button -->
                    <a href="addmoney.php" class="bg-white text-indigo-900 px-4 py-2 rounded-xl text-xs font-bold shadow-lg hover:bg-gray-100 transition flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Top Up
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Stats Grid -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-slate-800/60 p-4 rounded-2xl border border-slate-700/50 backdrop-blur-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <i class="fa-solid fa-bag-shopping text-xs"></i>
                    </div>
                    <span class="text-xs text-gray-400 font-bold uppercase">Orders</span>
                </div>
                <p class="text-xl font-bold text-white"><?php echo $total_orders; ?></p>
            </div>
            <div class="bg-slate-800/60 p-4 rounded-2xl border border-slate-700/50 backdrop-blur-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                        <i class="fa-solid fa-coins text-xs"></i>
                    </div>
                    <span class="text-xs text-gray-400 font-bold uppercase">Spent</span>
                </div>
                <p class="text-xl font-bold text-white"><?php echo $currency . number_format($total_spent); ?></p>
            </div>
        </div>

        <!-- 4. Settings List (iOS Style) -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <div class="divide-y divide-slate-700/50">
                
                <a href="order.php" class="flex items-center justify-between p-4 hover:bg-slate-700/50 transition cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-9 h-9 rounded-lg bg-blue-600/20 text-blue-500 flex items-center justify-center">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <span class="text-sm font-semibold text-gray-200">Order History</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-600 text-xs group-hover:text-white transition"></i>
                </a>

                <a href="addmoney.php" class="flex items-center justify-between p-4 hover:bg-slate-700/50 transition cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-9 h-9 rounded-lg bg-purple-600/20 text-purple-500 flex items-center justify-center">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                        <span class="text-sm font-semibold text-gray-200">Payment History</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-600 text-xs group-hover:text-white transition"></i>
                </a>

                <a href="<?php echo getSetting($conn, 'support_link'); ?>" class="flex items-center justify-between p-4 hover:bg-slate-700/50 transition cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-9 h-9 rounded-lg bg-green-600/20 text-green-500 flex items-center justify-center">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <span class="text-sm font-semibold text-gray-200">Help & Support</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-600 text-xs group-hover:text-white transition"></i>
                </a>

            </div>
        </div>

        <!-- 5. Logout Button -->
        <a href="logout.php" class="block w-full bg-slate-800/50 border border-red-500/20 text-red-500 font-bold py-4 rounded-2xl text-center hover:bg-red-500 hover:text-white transition active:scale-95 shadow-lg">
            <i class="fa-solid fa-power-off mr-2"></i> Log Out
        </a>

        <div class="text-center text-xs text-gray-600 font-mono pt-4">
            Member since <?php echo date('M Y', strtotime($u['created_at'])); ?>
        </div>

    </div>
</div>

<?php include 'common/bottom.php'; ?>