<?php
include 'common/header.php';
if(isset($_POST['add_prod'])){
    $cat = $_POST['cat_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $conn->query("INSERT INTO products (cat_id, name, price) VALUES ($cat, '$name', $price)");
}
?>
<h2 class="text-xl font-bold mb-4">Add Product</h2>
<form method="POST" class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4 max-w-lg mb-8">
    <select name="cat_id" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white">
        <?php $cats=$conn->query("SELECT * FROM categories"); while($c=$cats->fetch_assoc()) echo "<option value='{$c['id']}'>{$c['name']}</option>"; ?>
    </select>
    <input type="text" name="name" placeholder="Pack Name (e.g. 100 Diamonds)" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
    <input type="number" step="0.01" name="price" placeholder="Price" class="w-full bg-slate-900 border border-slate-600 p-3 rounded text-white" required>
    <button name="add_prod" class="w-full bg-green-600 py-3 rounded font-bold hover:bg-green-700">Add Product</button>
</form>

<h3 class="font-bold">Products List</h3>
<div class="space-y-2 mt-2">
<?php 
$ps = $conn->query("SELECT products.*, categories.name as gname FROM products JOIN categories ON products.cat_id = categories.id ORDER BY id DESC");
while($p=$ps->fetch_assoc()): ?>
    <div class="bg-slate-800 p-3 rounded flex justify-between border border-slate-700">
        <span><?php echo $p['gname']; ?> - <?php echo $p['name']; ?></span>
        <span class="font-bold text-green-400">₹<?php echo $p['price']; ?></span>
    </div>
<?php endwhile; ?>
</div>
</div></div></body></html>