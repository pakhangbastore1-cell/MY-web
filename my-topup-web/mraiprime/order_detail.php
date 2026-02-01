<?php
include 'common/header.php';
$id = $_GET['id'] ?? 0;
$order = $conn->query("SELECT o.*, u.name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id=$id")->fetch_assoc();

if(!$order) echo "<script>window.location='order.php';</script>";
?>

<div class="flex items-center gap-4 mb-6">
    <a href="order.php" class="bg-slate-800 p-2 rounded hover:bg-slate-700 text-white"><i class="fa-solid fa-arrow-left"></i></a>
    <h2 class="text-2xl font-bold">Order Details #<?php echo $order['id']; ?></h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="md:col-span-2 space-y-6">
        <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
            <h3 class="font-bold text-purple-400 mb-4 text-lg">Order Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-gray-500 mb-1">Product</div>
                    <div class="font-bold text-white text-lg"><?php echo $order['game_name']; ?></div>
                    <div class="text-gray-300"><?php echo $order['product_name']; ?></div>
                </div>
                <div class="text-right">
                    <div class="text-gray-500 mb-1">Amount</div>
                    <div class="font-bold text-green-400 text-xl">₹<?php echo $order['amount']; ?></div>
                    <div class="text-gray-400 text-xs">via <?php echo $order['payment_method']; ?></div>
                </div>
            </div>
            
            <div class="mt-6 pt-6 border-t border-slate-700">
                <div class="text-gray-500 mb-2">Submitted Data (Copy this)</div>
                <div class="bg-slate-900 p-4 rounded-lg font-mono select-all text-yellow-500 border border-slate-600">
                    <?php echo $order['inputs']; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- User & Actions -->
    <div class="space-y-6">
        <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
            <h3 class="font-bold text-blue-400 mb-4">Customer</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold text-white">
                    <?php echo substr($order['name'], 0, 1); ?>
                </div>
                <div>
                    <div class="font-bold"><?php echo $order['name']; ?></div>
                    <div class="text-xs text-gray-400">ID: <?php echo $order['user_id']; ?></div>
                </div>
            </div>
            <div class="space-y-2 text-sm text-gray-300">
                <div class="flex justify-between"><span>Email:</span> <span><?php echo $order['email']; ?></span></div>
                <div class="flex justify-between"><span>Phone:</span> <span><?php echo $order['phone']; ?></span></div>
                <div class="flex justify-between"><span>Date:</span> <span><?php echo date('d M, h:i A', strtotime($order['created_at'])); ?></span></div>
            </div>
        </div>

        <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
            <h3 class="font-bold text-white mb-4">Update Status</h3>
            <form action="order.php" method="POST" class="space-y-3">
                <input type="hidden" name="oid" value="<?php echo $order['id']; ?>">
                <button name="update_status" value="completed" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold transition flex justify-between px-4">
                    <span>Complete Order</span> <i class="fa-solid fa-check"></i>
                </button>
                <input type="hidden" name="status" value="completed"> <!-- Simple hack for single button form submission, ideally use JS or proper value handling -->
            </form>
            <!-- Separate forms for buttons to work simply without JS -->
            <form action="order.php" method="POST" class="mt-3">
                 <input type="hidden" name="oid" value="<?php echo $order['id']; ?>">
                 <input type="hidden" name="status" value="rejected">
                 <button class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-bold transition flex justify-between px-4">
                    <span>Reject / Refund</span> <i class="fa-solid fa-xmark"></i>
                </button>
            </form>
        </div>
    </div>
</div>
</div></div></body></html>