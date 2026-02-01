<?php
ob_start();
session_start();
include 'config.php';

// API HANDLER (Keep this for safety, though api_order.php handles most now)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (This part remains same as previous fix, just keeping it valid) ...
    // You can actually remove the POST logic here if using api_order.php strictly, 
    // but leaving it doesn't hurt.
}

ob_end_flush();
include 'common/header.php';

if(!isset($_SESSION['user_id'])) { echo "<script>window.location='login.php'</script>"; exit; }
?>

<div class="p-4 pb-24">
    <h2 class="text-2xl font-bold mb-6 flex items-center gap-3 text-white">
        <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center border border-slate-700">
            <i class="fa-solid fa-box-open text-purple-500 text-lg"></i>
        </div>
        My Orders
    </h2>

    <div class="space-y-4">
        <?php
        // Query to fetch orders
        $orders = $conn->query("SELECT * FROM orders WHERE user_id={$_SESSION['user_id']} ORDER BY id DESC");
        
        if($orders && $orders->num_rows > 0):
            while($o = $orders->fetch_assoc()):
                $display_id = !empty($o['order_id']) ? $o['order_id'] : $o['id'];
                
                // 🎨 DYNAMIC STATUS COLORS & ICONS
                $status_text = ucfirst($o['status']);
                $status_class = 'text-yellow-400 bg-yellow-400/10 border-yellow-400/20';
                $status_icon = 'fa-clock';

                if($o['status'] == 'completed') {
                    $status_text = "Success";
                    $status_class = 'text-green-400 bg-green-400/10 border-green-400/20';
                    $status_icon = 'fa-circle-check';
                } elseif($o['status'] == 'rejected') {
                    $status_text = "Failed";
                    $status_class = 'text-red-400 bg-red-400/10 border-red-400/20';
                    $status_icon = 'fa-circle-xmark';
                }

                // 🎮 DYNAMIC PRODUCT ICON (Fixes the blank box)
                $is_wallet = (strpos($o['game_name'], 'Wallet') !== false);
                // Icon Logic
                $prod_icon = $is_wallet ? 'fa-wallet' : 'fa-gamepad';
                // Gradient Logic
                $icon_bg = $is_wallet ? 'from-green-500 to-emerald-600 shadow-green-500/20' : 'from-purple-600 to-indigo-600 shadow-purple-500/20';
        ?>
        
        <!-- Order Card -->
        <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700/60 shadow-lg relative overflow-hidden group">
            
            <!-- Top Row: Icon + Details + Price -->
            <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-start gap-4">
                    
                    <!-- ✅ THE FIXED ICON -->
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br <?php echo $icon_bg; ?> flex items-center justify-center shadow-lg shrink-0">
                        <i class="fa-solid <?php echo $prod_icon; ?> text-2xl text-white drop-shadow-md"></i>
                    </div>

                    <div>
                        <div class="text-[10px] text-gray-500 font-mono mb-1 tracking-wider uppercase">Order #<?php echo $display_id; ?></div>
                        <h3 class="font-bold text-white text-base leading-tight mb-0.5"><?php echo htmlspecialchars($o['game_name']); ?></h3>
                        <p class="text-xs text-purple-400 font-medium"><?php echo htmlspecialchars($o['product_name']); ?></p>
                    </div>
                </div>

                <div class="text-right">
                    <span class="block font-bold text-white text-lg tracking-tight"><?php echo getSetting($conn, 'currency') . number_format($o['amount'], 2); ?></span>
                </div>
            </div>

            <!-- Divider -->
            <div class="h-px w-full bg-slate-700/50 mb-3"></div>

            <!-- Bottom Row: Data + Status -->
            <div class="flex items-center justify-between">
                
                <!-- Input Data (Truncated) -->
                <div class="bg-slate-900/60 px-3 py-1.5 rounded-lg border border-slate-700/50 max-w-[60%]">
                    <p class="text-[10px] text-gray-400 font-mono truncate select-all">
                        <i class="fa-regular fa-clipboard mr-1"></i> <?php echo htmlspecialchars($o['inputs']); ?>
                    </p>
                </div>

                <!-- Status Badge -->
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-bold <?php echo $status_class; ?>">
                    <i class="fa-solid <?php echo $status_icon; ?>"></i>
                    <?php echo $status_text; ?>
                </div>
            </div>

            <!-- Date (Absolute Bottom Left if needed, currently integrated nicely) -->
            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                <!-- Optional hover effect -->
            </div>
            
            <!-- Timestamp small -->
            <div class="mt-2 text-[10px] text-gray-600 text-right">
                <?php echo date('d M Y, h:i A', strtotime($o['created_at'])); ?>
            </div>

        </div>
        <?php endwhile; else: ?>
            
            <!-- Empty State -->
            <div class="flex flex-col items-center justify-center py-20 opacity-50">
                <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-box-open text-4xl text-gray-600"></i>
                </div>
                <p class="text-gray-400">No orders found</p>
                <a href="index.php" class="mt-4 px-6 py-2 bg-purple-600/20 text-purple-400 rounded-full text-sm font-bold border border-purple-500/30 hover:bg-purple-600 hover:text-white transition">Start Shopping</a>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php include 'common/bottom.php'; ?>