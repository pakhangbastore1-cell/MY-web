<?php 
// common/sidebar.php 
$support_link = getSetting($conn, 'support_link');
?>
<div id="sidebar" class="fixed inset-y-0 left-0 w-72 bg-slate-900/95 backdrop-blur-xl z-[60] transform -translate-x-full transition-transform duration-300 border-r border-slate-700">
    <div class="p-6 flex justify-between items-center border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center font-bold text-white text-xl">A</div>
            <span class="text-xl font-bold text-white tracking-wide">Menu</span>
        </div>
        <button onclick="document.getElementById('sidebar').classList.add('-translate-x-full')" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    
    <div class="p-4 space-y-2 overflow-y-auto h-[calc(100vh-80px)]">
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="bg-slate-800/50 p-4 rounded-xl mb-6 flex items-center gap-4 border border-slate-700/50">
            <img src="https://ui-avatars.com/api/?name=User&background=random" class="w-12 h-12 rounded-full border-2 border-purple-500">
            <div>
                <div class="font-bold text-white">My Account</div>
                <div class="text-xs text-purple-400">Balance: <?php echo getSetting($conn, 'currency'); ?><?php echo isset($user_balance) ? $user_balance : '0'; ?></div>
            </div>
        </div>
        <?php endif; ?>

        <a href="index.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white transition-all group">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-purple-600 transition-colors"><i class="fa-solid fa-house"></i></span>
            <span class="font-medium">Home</span>
        </a>
        <a href="mycode.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white transition-all group">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-yellow-500 group-hover:text-black transition-colors"><i class="fa-solid fa-trophy"></i></span>
            <span class="font-medium">Leaderboard</span>
        </a>
        <a href="order.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white transition-all group">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-blue-500 transition-colors"><i class="fa-solid fa-box-open"></i></span>
            <span class="font-medium">My Orders</span>
        </a>
        <a href="addmoney.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white transition-all group">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-green-500 transition-colors"><i class="fa-solid fa-wallet"></i></span>
            <span class="font-medium">Add Money</span>
        </a>
        <a href="<?php echo $support_link; ?>" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 text-gray-300 hover:text-white transition-all group">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-green-400 transition-colors"><i class="fa-brands fa-whatsapp"></i></span>
            <span class="font-medium">Support</span>
        </a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-red-500/10 text-red-400 hover:text-red-500 transition-all mt-10">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center"><i class="fa-solid fa-power-off"></i></span>
            <span class="font-medium">Logout</span>
        </a>
        <?php else: ?>
        <a href="login.php" class="flex items-center gap-4 p-3 rounded-xl hover:bg-purple-600/10 text-purple-400 hover:text-purple-500 transition-all mt-10">
            <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center"><i class="fa-solid fa-sign-in-alt"></i></span>
            <span class="font-medium">Login</span>
        </a>
        <?php endif; ?>
    </div>
</div>