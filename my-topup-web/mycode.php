<?php 
include 'common/header.php';
$currency = getSetting($conn, 'currency');
?>

<div class="p-4 pb-24">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-yellow-600 to-yellow-800 rounded-2xl p-6 mb-6 text-center shadow-lg relative overflow-hidden">
        <h1 class="text-2xl font-bold text-white relative z-10">🏆 Top Spenders</h1>
        <p class="text-yellow-100 text-sm relative z-10">Users who dominated the leaderboard this month!</p>
        <i class="fa-solid fa-crown absolute -bottom-6 -right-6 text-9xl text-white opacity-10 rotate-12"></i>
    </div>

    <!-- Leaderboard List -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
        <?php
        // Query to get top spenders based on completed orders
        $sql = "SELECT u.name, SUM(o.amount) as total_spent 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.status = 'completed' 
                GROUP BY u.id 
                ORDER BY total_spent DESC 
                LIMIT 10";
        $result = $conn->query($sql);
        $rank = 1;
        
        if($result->num_rows > 0):
            while($row = $result->fetch_assoc()):
                // Trophy Colors
                $trophy_color = 'text-gray-500'; // Default
                if($rank == 1) $trophy_color = 'text-yellow-400 drop-shadow-lg';
                if($rank == 2) $trophy_color = 'text-gray-300';
                if($rank == 3) $trophy_color = 'text-amber-600';
        ?>
        <div class="flex items-center justify-between p-4 border-b border-slate-700 last:border-0 hover:bg-slate-700/50 transition-colors">
            <div class="flex items-center gap-4">
                <div class="font-bold text-xl w-8 text-center <?php echo ($rank <= 3) ? 'italic' : 'text-gray-500'; ?>">
                    <?php if($rank <= 3): ?>
                        <i class="fa-solid fa-trophy <?php echo $trophy_color; ?>"></i>
                    <?php else: ?>
                        #<?php echo $rank; ?>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-white"><?php echo substr($row['name'], 0, 15) . (strlen($row['name'])>15?'...':''); ?></span>
                    <span class="text-xs text-gray-500">Rank <?php echo $rank; ?></span>
                </div>
            </div>
            <div class="font-mono font-bold text-purple-400 bg-slate-900/50 px-3 py-1 rounded-lg border border-slate-700">
                <?php echo $currency . number_format($row['total_spent']); ?>
            </div>
        </div>
        <?php 
            $rank++; 
            endwhile; 
        else:
        ?>
            <div class="p-8 text-center text-gray-500">
                <i class="fa-solid fa-ghost text-4xl mb-3"></i>
                <p>No records found yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'common/bottom.php'; ?>