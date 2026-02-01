<?php 
session_start();
include 'config.php';
if(isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    if ($action == 'login') {
        $email = $_POST['email'];
        $pass = $_POST['password'];
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=? OR phone=?");
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if ($pass === $row['password']) { // Use password_verify in production
                $_SESSION['user_id'] = $row['id'];
                echo json_encode(['status'=>'success']);
            } else echo json_encode(['status'=>'error', 'message'=>'Wrong password']);
        } else echo json_encode(['status'=>'error', 'message'=>'User not found']);
    } elseif ($action == 'signup') {
        $name = $_POST['name']; $email = $_POST['email']; $phone = $_POST['phone']; $pass = $_POST['password'];
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $pass);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            echo json_encode(['status'=>'success']);
        } else echo json_encode(['status'=>'error', 'message'=>'Email already exists']);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - APEX TOP UP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 text-white flex items-center justify-center min-h-screen p-4">

<div class="w-full max-w-md bg-slate-800 rounded-2xl p-6 shadow-2xl border border-slate-700">
    <div class="flex justify-center mb-6">
        <h1 class="text-2xl font-bold text-purple-500">APEX TOP UP</h1>
    </div>

    <div class="flex mb-6 bg-slate-900 rounded-full p-1">
        <button onclick="toggleTab('login')" id="tab-login" class="flex-1 py-2 rounded-full text-sm font-semibold bg-purple-600 transition-all">Login</button>
        <button onclick="toggleTab('signup')" id="tab-signup" class="flex-1 py-2 rounded-full text-sm font-semibold text-gray-400 transition-all">Sign Up</button>
    </div>

    <!-- Login Form -->
    <form id="loginForm" class="space-y-4">
        <input type="hidden" name="action" value="login">
        <div class="relative">
            <i class="fa-solid fa-envelope absolute left-4 top-3.5 text-gray-400"></i>
            <input type="text" name="email" placeholder="Email or Phone" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 outline-none focus:ring-2 focus:ring-purple-500 border border-slate-700 transition-all" required>
        </div>
        <div class="relative">
            <i class="fa-solid fa-lock absolute left-4 top-3.5 text-gray-400"></i>
            <input type="password" name="password" placeholder="Password" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 outline-none focus:ring-2 focus:ring-purple-500 border border-slate-700 transition-all" required>
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-3 rounded-xl font-bold shadow-lg shadow-purple-500/30 active:scale-95 transition-transform">Login</button>
    </form>

    <!-- Signup Form -->
    <form id="signupForm" class="space-y-4 hidden">
        <input type="hidden" name="action" value="signup">
        <div class="relative"><i class="fa-solid fa-user absolute left-4 top-3.5 text-gray-400"></i><input type="text" name="name" placeholder="Full Name" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 border border-slate-700" required></div>
        <div class="relative"><i class="fa-solid fa-phone absolute left-4 top-3.5 text-gray-400"></i><input type="text" name="phone" placeholder="Phone Number" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 border border-slate-700" required></div>
        <div class="relative"><i class="fa-solid fa-envelope absolute left-4 top-3.5 text-gray-400"></i><input type="email" name="email" placeholder="Email" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 border border-slate-700" required></div>
        <div class="relative"><i class="fa-solid fa-lock absolute left-4 top-3.5 text-gray-400"></i><input type="password" name="password" placeholder="Password" class="w-full bg-slate-900 rounded-xl py-3 pl-10 pr-4 border border-slate-700" required></div>
        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-3 rounded-xl font-bold shadow-lg shadow-purple-500/30 active:scale-95 transition-transform">Create Account</button>
    </form>

    <div id="msg" class="text-center mt-4 text-sm font-semibold"></div>
</div>

<script>
    function toggleTab(tab) {
        if(tab === 'login') {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('signupForm').classList.add('hidden');
            document.getElementById('tab-login').classList.add('bg-purple-600', 'text-white');
            document.getElementById('tab-login').classList.remove('text-gray-400');
            document.getElementById('tab-signup').classList.remove('bg-purple-600', 'text-white');
            document.getElementById('tab-signup').classList.add('text-gray-400');
        } else {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('signupForm').classList.remove('hidden');
            document.getElementById('tab-signup').classList.add('bg-purple-600', 'text-white');
            document.getElementById('tab-signup').classList.remove('text-gray-400');
            document.getElementById('tab-login').classList.remove('bg-purple-600', 'text-white');
            document.getElementById('tab-login').classList.add('text-gray-400');
        }
    }

    const handleForm = (id) => {
        document.getElementById(id).addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button');
            const originalText = btn.innerText;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';
            const formData = new FormData(this);
            fetch('login.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') window.location.href = 'index.php';
                else {
                    document.getElementById('msg').innerText = data.message;
                    document.getElementById('msg').className = 'text-center mt-4 text-sm font-semibold text-red-500';
                    btn.innerText = originalText;
                }
            });
        });
    }
    handleForm('loginForm');
    handleForm('signupForm');
</script>
</body>
</html>