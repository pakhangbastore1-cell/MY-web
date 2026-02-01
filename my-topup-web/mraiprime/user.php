<?php
include 'common/header.php';

// Handle Block/Unblock Logic
if(isset($_GET['toggle_id'])) {
    $uid = intval($_GET['toggle_id']);
    $current_status = intval($_GET['s']);
    $new_status = ($current_status == 1) ? 0 : 1;
    
    // Check if user status column exists, if not, create it (Auto-fix)
    $check_col = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
    if($check_col->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN status INT DEFAULT 1");
    }

    $conn->query("UPDATE users SET status=$new_status WHERE id=$uid");
    echo "<script>window.location='users.php';</script>";
}
?>

<div class="p-4 md:p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white flex items-center gap-2">
            <i class="fa-solid fa-users text-blue-500"></i> User Management
        </h2>
        <div class="bg-blue-600 px-4 py-1 rounded-full text-xs font-bold text-white">
            Total: <?php echo $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0]; ?>
        </div>
    </div>

    <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="bg-slate-700 text-white uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Details</th>
                        <th class="p-4">Wallet</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php
                    $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
                    if($users->num_rows > 0):
                        while($u = $users->fetch_assoc()):
                            // Ensure status exists (default 1)
                            $u_status = isset($u['status']) ? $u['status'] : 1;
                    ?>
                    <tr class="hover:bg-slate-700/50 transition-colors">
                        <td class="p-4 font-mono text-gray-500">#<?php echo $u['id']; ?></td>
                        <td class="p-4">
                            <div class="font-bold text-white text-base"><?php echo htmlspecialchars($u['name']); ?></div>
                            <div class="text-xs text-gray-400"><?php echo htmlspecialchars($u['email']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($u['phone']); ?></div>
                        </td>
                        <td class="p-4">
                            <span class="text-yellow-400 font-bold font-mono text-lg">₹<?php echo $u['balance']; ?></span>
                        </td>
                        <td class="p-4">
                            <?php if($u_status == 1): ?>
                                <span class="bg-green-500/10 text-green-400 px-2 py-1 rounded text-xs font-bold border border-green-500/20">Active</span>
                            <?php else: ?>
                                <span class="bg-red-500/10 text-red-400 px-2 py-1 rounded text-xs font-bold border border-red-500/20">Blocked</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-right">
                            <?php if($u_status == 1): ?>
                                <a href="users.php?toggle_id=<?php echo $u['id']; ?>&s=1" onclick="return confirm('Are you sure you want to BLOCK this user?')" class="inline-block bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition border border-red-600/30">
                                    <i class="fa-solid fa-ban"></i> Block
                                </a>
                            <?php else: ?>
                                <a href="users.php?toggle_id=<?php echo $u['id']; ?>&s=0" class="inline-block bg-green-600/10 hover:bg-green-600 text-green-500 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition border border-green-600/30">
                                    <i class="fa-solid fa-lock-open"></i> Unblock
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" class="p-8 text-center text-gray-500">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>