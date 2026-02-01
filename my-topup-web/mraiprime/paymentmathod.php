<?php
include 'common/header.php';

// Check if table exists, if not create (fallback if install.php missed it)
$conn->query("CREATE TABLE IF NOT EXISTS payment_methods (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), upi_id VARCHAR(100), logo VARCHAR(255), description TEXT)");

if(isset($_POST['add_method'])){
    $name = $_POST['name'];
    $upi = $_POST['upi_id'];
    $desc = $_POST['description'];
    // Assuming admin updates the MAIN UPI settings, but this allows multiple methods list
    // Updating global UPI setting for simplicity as per instantpay.php logic
    $conn->query("UPDATE settings SET upi_id='$upi' WHERE id=1");
    
    // Also save to list
    $conn->query("INSERT INTO payment_methods (name, upi_id, description) VALUES ('$name', '$upi', '$desc')");
}

// Delete
if(isset($_GET['del'])){
    $conn->query("DELETE FROM payment_methods WHERE id=".intval($_GET['del']));
    echo "<script>window.location='paymentmathod.php';</script>";
}
?>

<h2 class="text-2xl font-bold mb-6">Payment Methods</h2>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <form method="POST" class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4">
            <h3 class="font-bold border-b border-slate-700 pb-2 mb-2">Add Method</h3>
            <input type="text" name="name" placeholder="Method Name (e.g. PhonePe)" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
            <input type="text" name="upi_id" placeholder="UPI ID (e.g. 7085...@nyes)" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
            <textarea name="description" placeholder="Short Instruction" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white"></textarea>
            <button name="add_method" class="w-full bg-green-600 py-3 rounded font-bold hover:bg-green-700">Save Method</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <?php $pms = $conn->query("SELECT * FROM payment_methods"); while($pm = $pms->fetch_assoc()): ?>
        <div class="bg-slate-800 p-4 rounded-xl border border-slate-700 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-lg"><?php echo $pm['name']; ?></h4>
                <div class="text-purple-400 font-mono text-sm my-1"><?php echo $pm['upi_id']; ?></div>
                <p class="text-xs text-gray-500"><?php echo $pm['description']; ?></p>
            </div>
            <a href="?del=<?php echo $pm['id']; ?>" class="text-red-500 hover:text-white hover:bg-red-500 p-2 rounded transition-colors"><i class="fa-solid fa-trash"></i></a>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</div></div></body></html>