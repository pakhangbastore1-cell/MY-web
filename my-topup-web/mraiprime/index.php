<?php include 'common/header.php'; ?>

<?php
// 🛡️ SAFE QUERY HELPER
function getSafeCount($conn, $sql) {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_row();
        return $row[0] ?? 0;
    }
    return 0;
}

// Fetch Stats
$total_users = getSafeCount($conn, "SELECT COUNT(*) FROM users");
$pending_orders = getSafeCount($conn, "SELECT COUNT(*) FROM orders WHERE status='pending'");
$total_revenue = getSafeCount($conn, "SELECT SUM(amount) FROM orders WHERE status='completed'"); 
$active_games = getSafeCount($conn, "SELECT COUNT(*) FROM categories");
?>

<div class="p-2 md:p-6 pb-24">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Dashboard</h2>
            <p class="text-gray-400 text-sm">Welcome back, Admin</p>
        </div>
        <div class="text-right">
            <span class="bg-slate-800 border border-slate-700 text-gray-300 px-3 py-1 rounded-lg text-sm">
                <?php echo date('d M Y'); ?>
            </span>
        </div>
    </div>

    <!-- 📊 STATS GRID -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <!-- Users Card -->
        <div class="bg-slate-800 p-5 rounded-2xl border border-slate-700 shadow-lg relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-3xl font-bold text-white mb-1"><?php echo number_format($total_users); ?></div>
                <div class="text-sm text-gray-400 font-medium">Total Users</div>
            </div>
            <i class="fa-solid fa-users absolute -bottom-4 -right-4 text-6xl text-blue-500/10 group-hover:scale-110 transition-transform"></i>
        </div>

        <!-- Pending Orders Card -->
        <div class="bg-slate-800 p-5 rounded-2xl border border-slate-700 shadow-lg relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-3xl font-bold text-orange-400 mb-1"><?php echo number_format($pending_orders); ?></div>
                <div class="text-sm text-gray-400 font-medium">Pending Orders</div>
            </div>
            <i class="fa-solid fa-clock absolute -bottom-4 -right-4 text-6xl text-orange-500/10 group-hover:scale-110 transition-transform"></i>
        </div>

        <!-- Revenue Card -->
        <div class="bg-gradient-to-br from-green-600 to-emerald-900 p-5 rounded-2xl shadow-lg relative overflow-hidden group border border-green-500/30">
            <div class="relative z-10">
                <div class="text-3xl font-bold text-white mb-1">₹<?php echo number_format($total_revenue, 2); ?></div>
                <div class="text-sm text-green-100 font-medium">Total Revenue</div>
            </div>
            <i class="fa-solid fa-sack-dollar absolute -bottom-4 -right-4 text-6xl text-white/10 group-hover:scale-110 transition-transform"></i>
        </div>

        <!-- Active Games Card -->
        <div class="bg-slate-800 p-5 rounded-2xl border border-slate-700 shadow-lg relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-3xl font-bold text-purple-400 mb-1"><?php echo number_format($active_games); ?></div>
                <div class="text-sm text-gray-400 font-medium">Active Games</div>
            </div>
            <i class="fa-solid fa-gamepad absolute -bottom-4 -right-4 text-6xl text-purple-500/10 group-hover:scale-110 transition-transform"></i>
        </div>
    </div>

    <!-- ⚡ QUICK ACTIONS -->
    <h3 class="font-bold text-xl mb-4 text-gray-200 flex items-center gap-2">
        <i class="fa-solid fa-bolt text-yellow-500"></i> Quick Actions
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="game.php" class="bg-slate-800 p-4 rounded-xl flex flex-col items-center justify-center hover:bg-slate-700 border border-slate-700 transition-all hover:-translate-y-1">
            <div class="w-12 h-12 rounded-full bg-purple-500/10 flex items-center justify-center mb-2 text-purple-500 text-xl"><i class="fa-solid fa-plus"></i></div>
            <span class="text-sm font-bold text-gray-300">Add Game</span>
        </a>
        <a href="product.php" class="bg-slate-800 p-4 rounded-xl flex flex-col items-center justify-center hover:bg-slate-700 border border-slate-700 transition-all hover:-translate-y-1">
            <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center mb-2 text-blue-500 text-xl"><i class="fa-solid fa-tags"></i></div>
            <span class="text-sm font-bold text-gray-300">Add Product</span>
        </a>
        <a href="sliders.php" class="bg-slate-800 p-4 rounded-xl flex flex-col items-center justify-center hover:bg-slate-700 border border-slate-700 transition-all hover:-translate-y-1">
            <div class="w-12 h-12 rounded-full bg-pink-500/10 flex items-center justify-center mb-2 text-pink-500 text-xl"><i class="fa-solid fa-images"></i></div>
            <span class="text-sm font-bold text-gray-300">Sliders</span>
        </a>
        <a href="setting.php" class="bg-slate-800 p-4 rounded-xl flex flex-col items-center justify-center hover:bg-slate-700 border border-slate-700 transition-all hover:-translate-y-1">
            <div class="w-12 h-12 rounded-full bg-gray-500/10 flex items-center justify-center mb-2 text-gray-400 text-xl"><i class="fa-solid fa-gear"></i></div>
            <span class="text-sm font-bold text-gray-300">Settings</span>
        </a>
    </div>

    <!-- 📦 RECENT ORDERS -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
        <div class="p-5 border-b border-slate-700 flex justify-between items-center bg-slate-800/50">
            <h3 class="font-bold text-lg text-white">Recent Orders</h3>
            <a href="order.php" class="text-xs text-purple-400 hover:text-purple-300 font-bold uppercase tracking-wider bg-purple-500/10 px-3 py-1 rounded-full border border-purple-500/20">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-slate-900/80 text-gray-200 font-medium uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Item</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php
                    $rec_query = "SELECT orders.*, users.name as uname FROM orders JOIN users ON orders.user_id = users.id ORDER BY id DESC LIMIT 5";
                    $rec = $conn->query($rec_query);
                    
                    if($rec && $rec->num_rows > 0) {
                        while($r = $rec->fetch_assoc()) {
                            // Classic PHP Switch logic (Works on all versions)
                            $status_class = 'bg-gray-500/20 text-gray-400';
                            if($r['status'] == 'completed') $status_class = 'bg-green-500/20 text-green-400 border-green-500/30';
                            if($r['status'] == 'pending') $status_class = 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30';
                            if($r['status'] == 'rejected') $status_class = 'bg-red-500/20 text-red-400 border-red-500/30';
                    ?>
                    <tr class="hover:bg-slate-700/30 transition-colors">
                        <td class="p-4 font-mono text-xs text-gray-500">#<?php echo $r['id']; ?></td>
                        <td class="p-4 font-bold text-white"><?php echo htmlspecialchars($r['uname']); ?></td>
                        <td class="p-4 text-gray-300"><?php echo htmlspecialchars($r['game_name']); ?></td>
                        <td class="p-4 font-mono font-bold text-gray-200">₹<?php echo $r['amount']; ?></td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border <?php echo $status_class; ?>">
                                <?php echo ucfirst($r['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                    ?>
                    <tr>
                        <td colspan="5" class="p-10 text-center">
                            <i class="fa-solid fa-box-open text-4xl text-slate-600 mb-3"></i>
                            <p class="text-gray-500">No recent orders.</p>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Closing Divs from Header -->
</div> 
</div> 
</body>
</html>