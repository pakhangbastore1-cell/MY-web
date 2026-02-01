<?php 
include 'common/header.php'; 

// Status Update Logic
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $oid = intval($_POST['oid']); 
    $status = $_POST['status'];
    $order_q = $conn->query("SELECT * FROM orders WHERE id=$oid");
    if($order_q && $order_q->num_rows > 0){
        $o = $order_q->fetch_assoc();
        if($o['status'] != 'completed' && $status == 'completed') {
            if(stripos($o['game_name'], 'Wallet') !== false || stripos($o['product_name'], 'Wallet') !== false) {
                $conn->query("UPDATE users SET balance = balance + {$o['amount']} WHERE id={$o['user_id']}");
            }
        }
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $oid);
        $stmt->execute();
        echo "<script>window.location='order.php';</script>";
    }
}
?>

<div class="p-4 md:p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white flex items-center gap-2">
            <i class="fa-solid fa-list-check text-purple-500"></i> Manage Orders
        </h2>
        <div class="text-sm text-gray-400">
            Pending: <span class="text-yellow-400 font-bold"><?php echo $conn->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetch_row()[0]; ?></span>
        </div>
    </div>

    <div class="space-y-4 pb-20">
        <?php
        $orders = $conn->query("SELECT orders.*, users.name, users.email FROM orders LEFT JOIN users ON orders.user_id = users.id ORDER BY id DESC");
        if($orders->num_rows > 0):
        while($o = $orders->fetch_assoc()):
            $display_id = !empty($o['order_id']) ? $o['order_id'] : $o['id'];
            $border = ($o['status']=='pending') ? 'border-yellow-500/50' : (($o['status']=='completed') ? 'border-green-500/50' : 'border-red-500/50');
            $badge = ($o['status']=='pending') ? 'bg-yellow-500/20 text-yellow-400' : (($o['status']=='completed') ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400');
        ?>
        
        <div class="bg-slate-800 rounded-xl border <?php echo $border; ?> p-5 shadow-lg relative group">
            <div class="absolute top-0 right-0 px-3 py-1 text-[10px] font-bold uppercase rounded-bl-lg <?php echo $badge; ?>">
                <?php echo $o['status']; ?>
            </div>

            <!-- Order ID Display -->
            <div class="flex items-center gap-2 mb-2 text-xs text-purple-400 font-mono font-bold tracking-wider">
                <span>ORDER ID: #<?php echo $display_id; ?></span>
                <span class="text-gray-500 font-normal">• <?php echo date('d M, h:i A', strtotime($o['created_at'])); ?></span>
            </div>

            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <h3 class="font-bold text-white text-lg"><?php echo htmlspecialchars($o['game_name']); ?></h3>
                    <p class="text-gray-300 font-semibold mb-3"><?php echo htmlspecialchars($o['product_name']); ?></p>

                    <div class="bg-slate-900 p-3 rounded-lg border border-slate-700/50 mb-3">
                        <p class="text-[10px] text-gray-400 uppercase mb-1">USER INPUTS / TRX ID</p>
                        <div class="flex justify-between items-center">
                            <code class="text-sm text-white font-mono select-all"><?php echo htmlspecialchars($o['inputs']); ?></code>
                            <button onclick="navigator.clipboard.writeText('<?php echo addslashes($o['inputs']); ?>'); alert('Copied!')" class="text-gray-500 hover:text-white transition">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($o['name'] ?? 'Unknown'); ?> 
                        <span class="bg-slate-700 px-2 py-0.5 rounded text-xs text-gray-300"><?php echo $o['payment_method']; ?></span>
                    </div>
                </div>

                <div class="md:w-40 flex flex-col justify-between border-t md:border-t-0 md:border-l border-slate-700 pt-3 md:pt-0 md:pl-4">
                    <div class="text-right mb-3">
                        <span class="text-2xl font-bold text-white">₹<?php echo $o['amount']; ?></span>
                    </div>

                    <?php if($o['status'] == 'pending'): ?>
                        <form method="POST" class="space-y-2 w-full">
                            <input type="hidden" name="oid" value="<?php echo $o['id']; ?>">
                            <button type="submit" name="status" value="completed" class="w-full bg-green-600 hover:bg-green-500 text-white py-2 rounded-lg text-sm font-bold shadow-lg">Approve</button>
                            <button type="submit" name="status" value="rejected" class="w-full bg-red-600 hover:bg-red-500 text-white py-2 rounded-lg text-sm font-bold shadow-lg">Reject</button>
                        </form>
                    <?php else: ?>
                        <button disabled class="w-full bg-slate-700 text-gray-500 py-2 rounded-lg text-sm font-bold cursor-not-allowed opacity-50 text-center">
                            <?php echo strtoupper($o['status']); ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <div class="text-center text-gray-500 mt-10">No orders found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>