<?php
session_start();
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Trim removes accidental spaces from mobile keyboards
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Check DB
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        // Simple string comparison for the fix
        if ($pass === $row['password']) {
            $_SESSION['admin_logged'] = true;
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect Password";
        }
    } else {
        $error = "User Not Found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white h-screen flex items-center justify-center p-4">
    <form method="POST" class="bg-slate-800 p-8 rounded-2xl shadow-xl w-full max-w-sm border border-slate-700">
        <h2 class="text-2xl font-bold text-center text-purple-500 mb-6">Admin Panel</h2>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-500/20 text-red-400 p-3 rounded mb-4 text-center text-sm border border-red-500/50">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="space-y-4">
            <div>
                <label class="text-xs text-gray-500 ml-1">Username</label>
                <input type="text" name="username" placeholder="Enter Username" class="w-full p-3 bg-slate-900 rounded-xl border border-slate-600 outline-none focus:border-purple-500 transition-colors" required>
            </div>
            <div>
                <label class="text-xs text-gray-500 ml-1">Password</label>
                <input type="password" name="password" placeholder="Enter Password" class="w-full p-3 bg-slate-900 rounded-xl border border-slate-600 outline-none focus:border-purple-500 transition-colors" required>
            </div>
            <button class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-3 rounded-xl font-bold hover:opacity-90 transition-opacity shadow-lg shadow-purple-500/30">Login</button>
        </div>
    </form>
</body>
</html>