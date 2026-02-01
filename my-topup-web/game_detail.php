<?php 
include 'common/header.php';
$id = $_GET['id'] ?? 0;
$game = $conn->query("SELECT * FROM categories WHERE id=$id");
if(!$game || $game->num_rows == 0) die("<div class='p-10 text-center text-white'>Game not found</div>");
$game = $game->fetch_assoc();
?>

<!-- Header Animation -->
<div class="relative fade-in">
    <div class="h-48 w-full overflow-hidden">
        <img src="<?php echo $game['image']; ?>" class="w-full h-full object-cover blur-lg opacity-50 scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
    </div>
    <div class="absolute -bottom-8 left-6 flex items-end gap-4">
        <img src="<?php echo $game['image']; ?>" class="w-28 h-28 rounded-2xl border-4 border-slate-900 shadow-2xl z-10 bg-slate-800 object-cover">
        <div class="mb-3 z-10">
            <h1 class="text-3xl font-bold text-white drop-shadow-md tracking-wide"><?php echo $game['name']; ?></h1>
            <div class="flex gap-2 mt-1">
                <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 rounded border border-green-500/30">Instant</span>
                <span class="text-[10px] bg-purple-500/20 text-purple-400 px-2 py-0.5 rounded border border-purple-500/30">Secure</span>
            </div>
        </div>
    </div>
</div>
<div class="h-10"></div>

<div class="p-5 space-y-6 pb-28">
    
    <!-- Account Details (Inputs Fixed: Dark Background) -->
    <div class="bg-slate-800 p-5 rounded-3xl border border-slate-700 shadow-xl slide-up">
        <h3 class="font-bold mb-4 flex items-center gap-2 text-purple-400 text-sm uppercase tracking-wider">
            <i class="fa-solid fa-user"></i> Account Details
        </h3>
        <?php if($game['type'] == 'uid'): ?>
            <div class="grid grid-cols-5 gap-3">
                <div class="col-span-3">
                    <label class="text-xs text-gray-400 ml-1 mb-1 block">User ID</label>
                    <!-- Fixed: Used bg-slate-950 for darker look -->
                    <input type="number" id="uid" placeholder="12345678" class="bg-slate-950 w-full p-4 rounded-2xl border border-slate-700 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 text-white font-mono shadow-inner transition-all placeholder-gray-600">
                </div>
                <div class="col-span-2">
                    <label class="text-xs text-gray-400 ml-1 mb-1 block">Zone ID</label>
                    <input type="number" id="zone" placeholder="1234" class="bg-slate-950 w-full p-4 rounded-2xl border border-slate-700 outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 text-white font-mono shadow-inner transition-all placeholder-gray-600">
                </div>
            </div>
        <?php else: ?>
            <div>
                <label class="text-xs text-gray-400 ml-1 mb-1 block"><?php echo ($game['type']=='link')?'Link':'Player ID'; ?></label>
                <input type="text" id="uid" placeholder="Enter Details" class="bg-slate-950 w-full p-4 rounded-2xl border border-slate-700 outline-none focus:border-purple-500 text-white shadow-inner transition-all placeholder-gray-600">
            </div>
        <?php endif; ?>
    </div>

    <!-- Select Pack -->
    <div class="slide-up" style="animation-delay: 100ms;">
        <h3 class="font-bold mb-3 text-white text-sm uppercase tracking-wider pl-1">Select Pack</h3>
        <div class="grid grid-cols-2 gap-3">
            <?php
            $prods = $conn->query("SELECT * FROM products WHERE cat_id=$id ORDER BY price ASC");
            while($p = $prods->fetch_assoc()):
            ?>
            <div onclick="selectPack(this, <?php echo $p['price']; ?>, '<?php echo htmlspecialchars($p['name']); ?>')" 
                 class="pack-item bg-slate-800 p-4 rounded-2xl border border-slate-700 cursor-pointer relative transition-all active:scale-95 hover:bg-slate-750 group">
                <div class="text-sm font-semibold text-gray-300 leading-tight group-hover:text-white mb-4"><?php echo $p['name']; ?></div>
                <div class="flex justify-between items-end">
                    <div class="text-lg font-bold text-white"><?php echo $currency . $p['price']; ?></div>
                    <div class="radio-indicator text-gray-600 text-xl transition-transform duration-300"><i class="fa-regular fa-circle"></i></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Bottom Bar -->
<div class="fixed bottom-0 left-0 w-full bg-slate-900/90 backdrop-blur-xl border-t border-slate-700 p-4 z-40 flex items-center justify-between pb-6 shadow-[0_-5px_20px_rgba(0,0,0,0.5)]">
    <div>
        <div class="text-[10px] text-gray-400 uppercase tracking-wide">Total Payable</div>
        <div class="text-2xl font-bold text-purple-400" id="total-price"><?php echo $currency; ?>0</div>
    </div>
    <button onclick="openConfirm()" class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-3.5 rounded-2xl font-bold shadow-lg shadow-purple-500/30 active:scale-95 transition-transform text-white flex items-center gap-2">
        Buy Now <i class="fa-solid fa-bolt"></i>
    </button>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 z-50 flex items-end md:items-center justify-center bg-black/80 backdrop-blur-sm hidden transition-all duration-300">
    <div class="bg-slate-900 w-full md:w-96 rounded-t-3xl md:rounded-3xl p-6 border-t md:border border-slate-700 shadow-2xl animate-slide-up transform translate-y-0">
        
        <div class="w-12 h-1 bg-slate-600 rounded-full mx-auto mb-6 md:hidden"></div>
        <h2 class="text-lg font-bold text-white mb-4">Confirm Purchase</h2>
        
        <!-- Summary -->
        <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 mb-6 flex justify-between items-center">
            <div><p class="text-gray-400 text-xs uppercase mb-0.5">Product</p><p class="text-white font-bold text-sm uppercase" id="modal-pack">---</p></div>
            <div class="text-right"><p class="text-gray-400 text-xs uppercase mb-0.5">Price</p><p class="text-purple-400 font-bold text-lg" id="modal-price">---</p></div>
        </div>

        <h3 class="text-xs text-gray-400 uppercase mb-3 font-bold tracking-wide">Select Payment Method</h3>
        
        <div class="space-y-3 mb-8">
            <label class="flex items-center justify-between bg-slate-800/50 p-4 rounded-xl border border-slate-700 cursor-pointer hover:bg-slate-800 transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-500/10">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-purple-400"><i class="fa-solid fa-wallet"></i></div>
                    <div><div class="font-bold text-white text-sm">Wallet Balance</div><div class="text-xs text-gray-400">Available: <?php echo $currency.$user_balance; ?></div></div>
                </div>
                <input type="radio" name="pay_method" value="wallet" checked class="accent-purple-500 w-5 h-5">
            </label>
            <label class="flex items-center justify-between bg-slate-800/50 p-4 rounded-xl border border-slate-700 cursor-pointer hover:bg-slate-800 transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-500/10">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-green-400"><i class="fa-brands fa-google-pay text-lg"></i></div>
                    <div><div class="font-bold text-white text-sm">Pay via UPI</div><div class="text-xs text-gray-400">GPay, PhonePe, Paytm</div></div>
                </div>
                <input type="radio" name="pay_method" value="upi" class="accent-purple-500 w-5 h-5">
            </label>
        </div>
        
        <div class="flex gap-3">
            <button onclick="closeConfirm()" class="flex-1 py-3.5 rounded-xl bg-slate-800 text-white font-bold border border-slate-700">Cancel</button>
            <button onclick="processOrder()" class="flex-1 py-3.5 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold shadow-lg shadow-purple-500/30">Confirm</button>
        </div>
    </div>
</div>

<!-- Success Notification Modal -->
<div id="successModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/90 backdrop-blur-md hidden opacity-0 transition-opacity duration-300">
    <div class="bg-slate-800 p-8 rounded-3xl shadow-2xl text-center max-w-sm w-10/12 border border-slate-700 transform scale-90 transition-transform duration-300" id="successContent">
        <div class="w-20 h-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-[0_0_20px_rgba(34,197,94,0.4)]">
            <i class="fa-solid fa-check text-4xl text-green-500"></i>
        </div>
        <h2 class="text-2xl font-bold text-white mb-2">Order Submitted!</h2>
        <p class="text-gray-400 text-sm mb-6">Your purchase has been queued successfully.</p>
        <div class="w-full bg-slate-700 rounded-full h-1.5 mb-2 overflow-hidden">
            <div class="bg-green-500 h-1.5 rounded-full animate-[width_2s_ease-in-out_forwards]" style="width: 0%; animation-name: loadingBar;"></div>
        </div>
    </div>
</div>

<style>
    @keyframes loadingBar { from { width: 0%; } to { width: 100%; } }
</style>

<script>
    let selectedPrice = 0, selectedName = "";

    function selectPack(el, price, name) {
        document.querySelectorAll('.pack-item').forEach(d => {
            d.classList.remove('border-purple-500', 'bg-slate-700/80', 'ring-1', 'ring-purple-500');
            d.classList.add('border-slate-700', 'bg-slate-800');
            d.querySelector('.radio-indicator').innerHTML = '<i class="fa-regular fa-circle"></i>';
            d.querySelector('.radio-indicator').classList.remove('text-purple-500', 'scale-110');
        });
        el.classList.add('border-purple-500', 'bg-slate-700/80', 'ring-1', 'ring-purple-500');
        el.querySelector('.radio-indicator').innerHTML = '<i class="fa-solid fa-circle-dot"></i>';
        el.querySelector('.radio-indicator').classList.add('text-purple-500', 'scale-110');
        selectedPrice = price;
        selectedName = name;
        document.getElementById('total-price').innerText = '<?php echo $currency; ?>' + price;
    }

    function openConfirm() {
        if(selectedPrice === 0) return alert('Select a pack first');
        if(!document.getElementById('uid').value) {
            document.getElementById('uid').focus();
            return alert('Enter User ID');
        }
        document.getElementById('modal-pack').innerText = selectedName;
        document.getElementById('modal-price').innerText = '<?php echo $currency; ?>' + selectedPrice;
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function closeConfirm() { document.getElementById('confirmModal').classList.add('hidden'); }

    function processOrder() {
        <?php if(!$user_logged): ?>window.location.href = 'login.php'; return;<?php endif; ?>
        
        const method = document.querySelector('input[name="pay_method"]:checked').value;
        const uid = document.getElementById('uid').value;
        const zone = document.getElementById('zone') ? document.getElementById('zone').value : '';
        const btn = document.querySelector('#confirmModal button:last-child');
        const originalText = btn.innerHTML;

        if(method === 'upi') {
            const params = new URLSearchParams({ type: 'direct', game_id: <?php echo $id; ?>, pack: selectedName, amount: selectedPrice, uid: uid, zone: zone });
            window.location.href = 'instantpay.php?' + params.toString();
        } else {
            // Button Loading
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Processing...';
            btn.disabled = true;
            
            const formData = new FormData();
            formData.append('game_id', <?php echo $id; ?>);
            formData.append('pack_name', selectedName);
            formData.append('price', selectedPrice);
            formData.append('uid', uid);
            formData.append('zone', zone);
            
            fetch('api_order.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    // Hide Confirm Modal
                    document.getElementById('confirmModal').classList.add('hidden');
                    
                    // Show Success Modal with Animation
                    const successModal = document.getElementById('successModal');
                    const successContent = document.getElementById('successContent');
                    
                    successModal.classList.remove('hidden');
                    // Small delay to allow display:block to apply before opacity transition
                    setTimeout(() => {
                        successModal.classList.remove('opacity-0');
                        successContent.classList.remove('scale-90');
                        successContent.classList.add('scale-100');
                    }, 10);

                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'order.php';
                    }, 2000);
                } else {
                    alert(data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            })
            .catch(err => {
                alert('Connection Error');
                console.error(err);
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    }
</script>
</body>
</html>