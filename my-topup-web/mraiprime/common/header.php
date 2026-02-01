<?php
session_start();
if(!isset($_SESSION['admin_logged'])) header("Location: login.php");
include '../config.php';
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 text-gray-100 font-sans">
<div class="flex min-h-screen">
    <!-- Desktop Sidebar -->
    <div class="w-64 bg-slate-800 hidden md:block border-r border-slate-700 fixed h-full">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-white tracking-wider">APEX <span class="text-purple-500">ADMIN</span></h1>
        </div>
        <nav class="space-y-1 px-3">
            <a href="index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='index.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-chart-pie w-6"></i> Dashboard
            </a>
            <a href="order.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='order.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-list-check w-6"></i> Orders
            </a>
            <a href="users.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='users.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-users w-6"></i> Users
            </a>
            <a href="game.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='game.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-gamepad w-6"></i> Games
            </a>
            <a href="product.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='product.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-tags w-6"></i> Products
            </a>
            <a href="sliders.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='sliders.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-images w-6"></i> Sliders
            </a>
            <a href="setting.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='setting.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
                <i class="fa-solid fa-gear w-6"></i> Settings
            </a>
            <a href="login.php" class="flex items-center gap-3 py-3 px-4 rounded-xl text-red-400 hover:bg-red-500/10 mt-10">
                <i class="fa-solid fa-power-off w-6"></i> Logout
            </a>
        </nav><a href="users.php" class="flex items-center gap-3 py-3 px-4 rounded-xl transition <?php echo $page=='users.php'?'bg-purple-600 text-white':'text-gray-400 hover:bg-slate-700'; ?>">
    <i class="fa-solid fa-users w-6"></i> Users
</a>
    </div>

    <!-- Mobile Header & Content Wrapper -->
    <div class="flex-1 md:ml-64">
        <!-- Mobile Header -->
        <div class="md:hidden bg-slate-800 p-4 border-b border-slate-700 flex justify-between items-center sticky top-0 z-50">
            <span class="font-bold text-lg">Admin Panel</span>
            <div class="flex gap-4">
                <a href="order.php"><i class="fa-solid fa-list-check text-xl"></i></a>
                <a href="index.php"><i class="fa-solid fa-home text-xl"></i></a>
            </div>
        </div>
        
        <!-- Content Output -->