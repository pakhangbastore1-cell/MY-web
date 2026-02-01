<?php
include 'common/header.php';

// ADD GAME
if(isset($_POST['add_game'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    
    // Image Upload
    $target_dir = "../assets/games/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $db_path = "assets/games/" . $file_name;

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO categories (name, type, image) VALUES ('$name', '$type', '$db_path')");
        echo "<script>window.location='game.php';</script>";
    }
}

// DELETE GAME
if(isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM categories WHERE id=$id");
    echo "<script>window.location='game.php';</script>";
}
?>

<div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Add Form -->
    <div>
        <h2 class="text-xl font-bold mb-4 text-white">Add New Game</h2>
        <form method="POST" enctype="multipart/form-data" class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4">
            <div>
                <label class="text-gray-400 text-sm">Game Name</label>
                <input type="text" name="name" class="w-full bg-slate-900 border border-slate-600 p-3 rounded-lg text-white mt-1" required>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Input Type</label>
                <select name="type" class="w-full bg-slate-900 border border-slate-600 p-3 rounded-lg text-white mt-1">
                    <option value="uid">UID + Zone (e.g. MLBB)</option>
                    <option value="fps">UID Only (e.g. BGMI/FF)</option>
                    <option value="link">Link (Social/Apps)</option>
                </select>
            </div>
            <div>
                <label class="text-gray-400 text-sm">Game Image</label>
                <input type="file" name="image" required class="w-full bg-slate-900 text-gray-300 border border-slate-600 rounded-lg mt-1 file:bg-purple-600 file:text-white file:border-0 file:py-2 file:px-4 cursor-pointer">
            </div>
            <button name="add_game" class="w-full bg-purple-600 py-3 rounded-xl font-bold hover:bg-purple-700 text-white shadow-lg shadow-purple-500/30">
                Add Game
            </button>
        </form>
    </div>

    <!-- Game List -->
    <div>
        <h2 class="text-xl font-bold mb-4 text-white">Existing Games</h2>
        <div class="space-y-3 h-[500px] overflow-y-auto pr-2">
            <?php $gs = $conn->query("SELECT * FROM categories ORDER BY id DESC"); while($g=$gs->fetch_assoc()): ?>
                <div class="bg-slate-800 p-3 rounded-xl border border-slate-700 flex items-center gap-4">
                    <img src="../<?php echo $g['image']; ?>" class="w-16 h-16 object-cover rounded-lg bg-slate-900">
                    <div class="flex-1">
                        <div class="font-bold text-white"><?php echo $g['name']; ?></div>
                        <div class="text-xs text-purple-400 uppercase"><?php echo $g['type']; ?></div>
                    </div>
                    <a href="game.php?del=<?php echo $g['id']; ?>" onclick="return confirm('Delete this game?')" class="w-10 h-10 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
</body>
</html>