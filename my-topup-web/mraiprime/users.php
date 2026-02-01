<?php
include 'common/header.php';

// ---------------------------------------------------
// 1. AUTO-FIX DATABASE (Ensures 'status' column exists)
// ---------------------------------------------------
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
if($check->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN status INT DEFAULT 1"); // 1=Active, 0=Blocked
}

// ---------------------------------------------------
// 2. HANDLE ACTIONS (Block, Unblock, Delete)
// ---------------------------------------------------
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if($action == 'block') {
        $conn->query("UPDATE users SET status=0 WHERE id=$id");
        echo "<script>window.location='users.php';</script>";
    } 
    elseif($action == 'unblock') {
        $conn->query("UPDATE users SET status=1 WHERE id=$id");
        echo "<script>window.location='users.php';</script>";
    } 
    elseif($action == 'delete') {
        $conn->query("DELETE FROM users WHERE id=$id");
        $conn->query("DELETE FROM orders WHERE user_id=$id"); // Cleanup orders
        echo "<script>window.location='users.php';</script>";
    }
}

// ---------------------------------------------------
// 3. FETCH USERS
// ---------------------------------------------------
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM users";
if($search) {
    $sql .= " WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%'";
}
$sql .= " ORDER BY id DESC";
$users = $conn->query($sql);
?>

<div class="p-4 md:p-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-users text-blue-500"></i> User Management
            </h2>
            <p class="text-gray-400 text-sm">Manage registered users, balances, and access.</p>
        </div>
        
        <!-- Search Bar -->
        <form class="w-full md:w-auto relative">
            <i class="fa-solid fa-search absolute left-3 top-3.5 text-gray-500"></i>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search Name, Email..." class="w-full md:w-64 bg-slate-800 border border-slate-700 text-white pl-10 pr-4 py-2.5 rounded-xl outline-none focus:border-blue-500 transition">
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="bg-slate-700/50 text-white uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">User Details</th>
                        <th class="p-4">Wallet Balance</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php if($users->num_rows > 0): ?>
                        <?php while($u = $users->fetch_assoc()): 
                            $status = $u['status'] ?? 1;
                        ?>
                        <tr class="hover:bg-slate-700/30 transition">
                            <td class="p-4 font-mono text-gray-500">#<?php echo $u['id']; ?></td>
                            <td class="p-4">
                                <div class="font-bold text-white text-base"><?php echo htmlspecialchars($u['name']); ?></div>
                                <div class="flex flex-col gap-0.5 mt-1">
                                    <span class="text-xs text-gray-400"><i class="fa-solid fa-envelope mr-1"></i> <?php echo htmlspecialchars($u['email']); ?></span>
                                    <span class="text-xs text-gray-500"><i class="fa-solid fa-phone mr-1"></i> <?php echo htmlspecialchars($u['phone']); ?></span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="bg-slate-900 px-3 py-1 rounded-lg text-yellow-400 font-bold font-mono border border-slate-700">
                                    <?php echo getSetting($conn, 'currency') . $u['balance']; ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <?php if($status == 1): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-green-500/10 text-green-400 border border-green-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-red-500/10 text-red-400 border border-red-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Blocked
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <?php if($status == 1): ?>
                                        <a href="users.php?action=block&id=<?php echo $u['id']; ?>" onclick="return confirm('Block this user? They won\'t be able to login.')" class="p-2 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition" title="Block User">
                                            <i class="fa-solid fa-ban"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="users.php?action=unblock&id=<?php echo $u['id']; ?>" class="p-2 rounded-lg bg-green-500/10 text-green-500 hover:bg-green-500 hover:text-white transition" title="Unblock User">
                                            <i class="fa-solid fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="users.php?action=delete&id=<?php echo $u['id']; ?>" onclick="return confirm('⚠️ DANGER: This will delete the user and their order history permanently!')" class="p-2 rounded-lg bg-slate-700 text-gray-400 hover:bg-red-600 hover:text-white transition" title="Delete User">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-500">
                                <i class="fa-solid fa-user-slash text-4xl mb-3 opacity-50"></i>
                                <p>No users found matching your search.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>