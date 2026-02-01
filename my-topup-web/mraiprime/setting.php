<?php
include 'common/header.php';

// 1. Ensure ID 1 exists (Auto-fix if deleted)
$check = $conn->query("SELECT id FROM settings WHERE id=1");
if($check->num_rows == 0) {
    $conn->query("INSERT INTO settings (id, upi_id) VALUES (1, '7085630147@nyes')");
}

// 2. Handle Save
if(isset($_POST['save_settings'])) {
    $site_name = $_POST['site_name'];
    $upi_id = $_POST['upi_id'];
    $whatsapp = $_POST['whatsapp_link'];
    $marquee = $_POST['marquee_text'];

    // Update query
    $stmt = $conn->prepare("UPDATE settings SET site_name=?, upi_id=?, whatsapp_link=?, marquee_text=? WHERE id=1");
    
    if($stmt) {
        $stmt->bind_param("ssss", $site_name, $upi_id, $whatsapp, $marquee);
        if($stmt->execute()) {
            echo "<script>alert('✅ Settings Saved Successfully!'); window.location='setting.php';</script>";
        } else {
            echo "<script>alert('❌ Save Failed: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('❌ Database Error: " . $conn->error . "');</script>";
    }
}

// 3. Fetch Current Data
$s = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
?>

<div class="p-4 md:p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-white flex items-center gap-2">
        <i class="fa-solid fa-gear text-purple-500"></i> General Settings
    </h2>
    
    <form method="POST" class="space-y-6 bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl">
        
        <!-- Site Name -->
        <div>
            <label class="block text-gray-400 text-sm mb-2 font-semibold">Site Name</label>
            <input type="text" name="site_name" value="<?php echo htmlspecialchars($s['site_name'] ?? ''); ?>" class="w-full bg-slate-900 border border-slate-600 rounded-lg p-3 text-white outline-none focus:border-purple-500 transition">
        </div>

        <!-- UPI ID -->
        <div>
            <label class="block text-purple-400 text-sm mb-2 font-bold flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i> Admin UPI ID (for QR Codes)
            </label>
            <input type="text" name="upi_id" value="<?php echo htmlspecialchars($s['upi_id'] ?? ''); ?>" placeholder="e.g. name@okhdfcbank" class="w-full bg-slate-900 border border-purple-500/50 rounded-lg p-3 text-yellow-400 font-mono font-bold outline-none focus:ring-2 focus:ring-purple-500/50 transition">
            <p class="text-xs text-gray-500 mt-2">
                This ID will be used to generate the QR code on the payment page.
            </p>
        </div>

        <!-- WhatsApp Link -->
        <div>
            <label class="block text-gray-400 text-sm mb-2 font-semibold">WhatsApp Channel Link</label>
            <input type="text" name="whatsapp_link" value="<?php echo htmlspecialchars($s['whatsapp_link'] ?? ''); ?>" class="w-full bg-slate-900 border border-slate-600 rounded-lg p-3 text-white outline-none focus:border-purple-500 transition">
        </div>

        <!-- Marquee -->
        <div>
            <label class="block text-gray-400 text-sm mb-2 font-semibold">Marquee Text</label>
            <textarea name="marquee_text" class="w-full bg-slate-900 border border-slate-600 rounded-lg p-3 text-white h-24 outline-none focus:border-purple-500 transition"><?php echo htmlspecialchars($s['marquee_text'] ?? ''); ?></textarea>
        </div>

        <!-- Save Button -->
        <button type="submit" name="save_settings" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 py-3.5 rounded-xl font-bold text-white shadow-lg hover:shadow-blue-500/30 transition transform active:scale-95 flex items-center justify-center gap-2">
            <i class="fa-solid fa-save"></i> Save Changes
        </button>
    </form>
</div>
</body>
</html>