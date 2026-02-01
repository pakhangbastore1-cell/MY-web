<?php
include 'common/header.php';

// Handle Upload
if(isset($_POST['add_slider'])){
    $target_dir = "../assets/sliders/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_name = time() . "_" . basename($_FILES["slider_img"]["name"]);
    $target_file = $target_dir . $file_name;
    $db_path = "assets/sliders/" . $file_name; // Path stored in DB
    
    if(move_uploaded_file($_FILES["slider_img"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO sliders (image) VALUES ('$db_path')");
        echo "<script>alert('Slider Added!'); window.location='sliders.php';</script>";
    } else {
        echo "<script>alert('Upload Failed');</script>";
    }
}

// Handle Delete
if(isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM sliders WHERE id=$id");
    echo "<script>window.location='sliders.php';</script>";
}
?>

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Manage Sliders</h2>
    </div>

    <!-- Upload Form -->
    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 mb-8">
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <label class="block text-gray-400 text-sm mb-2">Upload Banner (Rec: 800x400px)</label>
            <input type="file" name="slider_img" required class="block w-full text-sm text-gray-400
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-purple-600 file:text-white
                hover:file:bg-purple-700 cursor-pointer bg-slate-900 rounded-lg border border-slate-600
            "/>
            <button name="add_slider" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition">
                <i class="fa-solid fa-upload mr-2"></i> Upload Slider
            </button>
        </form>
    </div>

    <!-- List -->
    <h3 class="font-bold text-white mb-4">Active Sliders</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php 
        $sliders = $conn->query("SELECT * FROM sliders ORDER BY id DESC");
        if($sliders->num_rows > 0):
            while($s = $sliders->fetch_assoc()): 
        ?>
        <div class="bg-slate-800 p-2 rounded-xl border border-slate-700 relative group">
            <img src="../<?php echo $s['image']; ?>" class="w-full h-40 object-cover rounded-lg">
            <a href="sliders.php?del=<?php echo $s['id']; ?>" onclick="return confirm('Delete this slider?')" class="absolute top-4 right-4 bg-red-600 text-white p-2 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 transition">
                <i class="fa-solid fa-trash"></i>
            </a>
        </div>
        <?php endwhile; else: ?>
        <div class="text-gray-500">No sliders found.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>