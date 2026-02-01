<?php
// Fetch games for the search function
if(isset($conn)) {
    $search_data = [];
    $s_query = $conn->query("SELECT id, name, image FROM categories WHERE status=1");
    if($s_query) {
        while($row = $s_query->fetch_assoc()) {
            $search_data[] = $row;
        }
    }
}
?>

<!-- Bottom Navigation Bar -->
<div class="fixed bottom-0 left-0 w-full bg-slate-900/90 border-t border-slate-700/50 pb-2 pt-2 z-40 flex justify-around items-center backdrop-blur-xl bg-opacity-90 shadow-[0_-5px_20px_rgba(0,0,0,0.3)]">
    
    <!-- Home -->
    <a href="index.php" class="flex flex-col items-center text-gray-400 hover:text-purple-400 transition <?php echo ($current_page=='index.php')?'text-purple-500':''; ?>">
        <i class="fa-solid fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>

    <!-- Add Money -->
    <a href="addmoney.php" class="flex flex-col items-center text-gray-400 hover:text-purple-400 transition <?php echo ($current_page=='addmoney.php')?'text-purple-500':''; ?>">
        <i class="fa-solid fa-wallet text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Add Money</span>
    </a>

    <!-- CENTRAL SEARCH BUTTON (Updated) -->
    <div class="relative -top-6">
        <button onclick="toggleSearch()" class="flex items-center justify-center w-14 h-14 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full shadow-lg shadow-purple-500/50 hover:shadow-purple-500/70 hover:scale-105 active:scale-95 transition-all duration-300 ring-4 ring-slate-900">
            <i class="fa-solid fa-magnifying-glass text-white text-xl"></i>
        </button>
    </div>

    <!-- History -->
    <a href="order.php" class="flex flex-col items-center text-gray-400 hover:text-purple-400 transition <?php echo ($current_page=='order.php')?'text-purple-500':''; ?>">
        <i class="fa-solid fa-clock-rotate-left text-xl mb-1"></i>
        <span class="text-[10px] font-medium">History</span>
    </a>

    <!-- Profile -->
    <a href="profile.php" class="flex flex-col items-center text-gray-400 hover:text-purple-400 transition <?php echo ($current_page=='profile.php')?'text-purple-500':''; ?>">
        <i class="fa-solid fa-user text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Profile</span>
    </a>
</div>

<!-- ========================================== -->
<!-- 🔍 SEARCH OVERLAY (Full Screen Modal) -->
<!-- ========================================== -->
<div id="searchOverlay" class="fixed inset-0 bg-slate-900/95 z-[100] hidden backdrop-blur-xl flex flex-col transition-all duration-300 opacity-0 transform translate-y-10">
    
    <!-- Search Header -->
    <div class="p-4 flex items-center gap-3 border-b border-slate-700/50 bg-slate-900 shadow-md">
        <button onclick="toggleSearch()" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:text-white transition">
            <i class="fa-solid fa-arrow-left"></i>
        </button>
        <div class="flex-1 relative">
            <i class="fa-solid fa-search absolute left-4 top-3.5 text-gray-500"></i>
            <input type="text" id="searchInput" onkeyup="filterGames()" placeholder="Search your game..." class="w-full bg-slate-800 border border-slate-700 text-white pl-10 pr-4 py-3 rounded-xl outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition shadow-inner">
        </div>
    </div>

    <!-- Search Results -->
    <div class="flex-1 overflow-y-auto p-4 custom-scroll">
        <p id="search-placeholder" class="text-center text-gray-500 mt-10 text-sm">Type to search for games...</p>
        <div id="searchResults" class="grid grid-cols-3 gap-3">
            <!-- Results will be injected here via JS -->
        </div>
        
        <!-- No Results Msg -->
        <div id="noResults" class="hidden flex flex-col items-center justify-center mt-20 text-gray-500">
            <i class="fa-solid fa-ghost text-4xl mb-3 opacity-50"></i>
            <p>No games found.</p>
        </div>
    </div>
</div>

<!-- Support FAB -->
<?php $s_link = isset($conn) ? getSetting($conn, 'support_link') : '#'; ?>
<a href="<?php echo $s_link; ?>" class="fixed bottom-24 right-4 w-12 h-12 bg-[#25D366] rounded-full flex items-center justify-center shadow-lg z-30 hover:scale-110 transition-transform active:scale-95">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>

<!-- Scripts -->
<script>
    // 1. Load Game Data from PHP
    const allGames = <?php echo json_encode($search_data); ?>;

    // 2. Toggle Search Modal
    function toggleSearch() {
        const modal = document.getElementById('searchOverlay');
        const input = document.getElementById('searchInput');
        const body = document.body;

        if (modal.classList.contains('hidden')) {
            // Open
            modal.classList.remove('hidden');
            // Small delay for animation
            setTimeout(() => {
                modal.classList.remove('opacity-0', 'translate-y-10');
            }, 10);
            input.focus();
            body.style.overflow = 'hidden'; // Stop background scroll
            filterGames(); // Show all initially
        } else {
            // Close
            modal.classList.add('opacity-0', 'translate-y-10');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
            input.value = '';
            body.style.overflow = 'auto';
        }
    }

    // 3. Filter Logic
    function filterGames() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const container = document.getElementById('searchResults');
        const noRes = document.getElementById('noResults');
        const placeholder = document.getElementById('search-placeholder');

        container.innerHTML = ''; // Clear previous

        // If empty input, show suggestions or all games (optional)
        // Here we show all games if empty, or filter if typed
        
        let matchCount = 0;

        allGames.forEach(game => {
            if (game.name.toLowerCase().includes(query)) {
                matchCount++;
                const card = `
                    <a href="game_detail.php?id=${game.id}" class="block group animate-fade-in">
                        <div class="bg-slate-800 p-2 rounded-xl border border-slate-700 hover:border-purple-500 transition shadow-md active:scale-95">
                            <img src="${game.image}" class="w-full aspect-square object-cover rounded-lg mb-2 bg-slate-900">
                            <h3 class="font-bold text-center text-xs text-white truncate">${game.name}</h3>
                            <div class="text-[10px] text-center text-green-400 mt-0.5">Top Up</div>
                        </div>
                    </a>
                `;
                container.innerHTML += card;
            }
        });

        // UI States
        if (query.length === 0 && matchCount === 0) {
           // Should ideally show "Recent" or "All", for now showing all
        }

        if (matchCount === 0) {
            noRes.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            noRes.classList.add('hidden');
            placeholder.classList.add('hidden');
        }
    }

    // Security Scripts
    document.addEventListener('contextmenu', event => event.preventDefault());
    document.onkeydown = function(e) {
        if(e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0))) return false;
    }
</script>

<style>
    /* Custom Scrollbar for Search Results */
    .custom-scroll::-webkit-scrollbar { width: 4px; }
    .custom-scroll::-webkit-scrollbar-track { background: #1e293b; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
</style>
</body>
</html>