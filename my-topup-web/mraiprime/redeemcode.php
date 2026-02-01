<?php
include 'common/header.php';

// Setup Table if missing
$conn->query("CREATE TABLE IF NOT EXISTS redeem_codes (id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(50), amount DECIMAL(10,2), status INT DEFAULT 1)");

if(isset($_POST['add_code'])){
    $code = $_POST['code'];
    $amt = $_POST['amount'];
    $conn->query("INSERT INTO redeem_codes (code, amount) VALUES ('$code', '$amt')");
}

if(isset($_GET['del'])){
    $conn->query("DELETE FROM redeem_codes WHERE id=".intval($_GET['del']));
    echo "<script>window.location='redeemcode.php';</script>";
}
?>

<h2 class="text-2xl font-bold mb-6">Manage Redeem Codes</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <form method="POST" class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4 h-fit">
        <input type="text" name="code" placeholder="Enter Code (e.g. SAVE20)" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
        <input type="number" name="amount" placeholder="Amount / Value" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
        <button name="add_code" class="w-full bg-purple-600 py-3 rounded font-bold hover:bg-purple-700">Create Code</button>
    </form>

    <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden">
        <table class="w-full text-left text-sm text-gray-400">
            <thead class="bg-slate-900 text-gray-200">
                <tr>
                    <th class="p-4">Code</th>
                    <th class="p-4">Value</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php $codes = $conn->query("SELECT * FROM redeem_codes"); while($c = $codes->fetch_assoc()): ?>
                <tr>
                    <td class="p-4 font-mono text-white"><?php echo $c['code']; ?></td>
                    <td class="p-4 text-green-400"><?php echo $c['amount']; ?></td>
                    <td class="p-4"><span class="bg-green-500/10 text-green-500 px-2 py-1 rounded text-xs">Active</span></td>
                    <td class="p-4 text-right"><a href="?del=<?php echo $c['id']; ?>" class="text-red-500"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</div></div></body></html>