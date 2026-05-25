<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

// Fetch stats
$total_movies = $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_banners = $pdo->query("SELECT COUNT(*) FROM banners")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar {
            background: linear-gradient(180deg, #DC2626 0%, #EC4899 100%);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex">
    
    <!-- Sidebar -->
    <div class="sidebar w-64 text-white flex flex-col justify-between">
        <div class="p-6">
            <h2 class="text-2xl font-black tracking-wide border-b border-rose-300 pb-4 mb-4">blue watch</h2>
            <nav class="space-y-4">
                <a href="index.php" class="block py-2 px-3 bg-white/20 rounded font-bold">Dashboard</a>
                <a href="movies.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Movies</a>
                <a href="categories.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Categories</a>
                <a href="banners.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Banners</a>
                <a href="settings.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Settings</a>
            </nav>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-xs text-rose-100 italic">User: <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            <a href="logout.php" class="block text-center py-2 bg-black/20 hover:bg-black/30 rounded text-sm font-bold">Logout</a>
            <div class="text-center text-[10px] text-white/50">made by nasa kun</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <header class="flex justify-between items-center mb-10 pb-4 border-b">
            <div>
                <h1 class="text-3xl font-black text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-500 mt-1">Status overview & management portal</p>
            </div>
            <a href="manage_movie.php" class="bg-[#DC2626] text-white font-bold py-2.5 px-5 rounded-lg shadow-md hover:bg-[#B91C1C]">
                + Add Movie
            </a>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Movies Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-[#DC2626]">
                <div class="text-sm font-medium text-gray-500 uppercase">Total Movies</div>
                <div class="text-4xl font-extrabold text-[#DC2626] mt-2"><?php echo $total_movies; ?></div>
                <div class="mt-4 text-xs text-gray-400">Published items inside the database</div>
            </div>

            <!-- Total Categories Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-[#EC4899]">
                <div class="text-sm font-medium text-gray-500 uppercase">Categories</div>
                <div class="text-4xl font-extrabold text-[#EC4899] mt-2"><?php echo $total_categories; ?></div>
                <div class="mt-4 text-xs text-gray-400 font-medium text-pink-600"><a href="categories.php">Manage genres & categories &rarr;</a></div>
            </div>

            <!-- Total Banners Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-rose-400">
                <div class="text-sm font-medium text-gray-500 uppercase">Featured Slider Banners</div>
                <div class="text-4xl font-extrabold text-rose-500 mt-2"><?php echo $total_banners; ?></div>
                <div class="mt-4 text-xs text-rose-500 font-medium"><a href="banners.php">Edit featured homepage sliders &rarr;</a></div>
            </div>
        </div>

        <div class="mt-10 bg-white shadow-md rounded-xl p-6">
            <h3 class="text-lg font-bold mb-4 text-gray-800 border-b pb-2">Quick Actions</h3>
            <div class="flex flex-wrap gap-4">
                <a href="movies.php" class="py-3 px-5 border border-[#DC2626] text-[#DC2626] rounded-lg font-bold hover:bg-red-50 text-sm">List All Movies</a>
                <a href="categories.php" class="py-3 px-5 border border-[#EC4899] text-[#EC4899] rounded-lg font-bold hover:bg-pink-50 text-sm">Add New Genre</a>
                <a href="banners.php" class="py-3 px-5 border border-rose-400 text-rose-500 rounded-lg font-bold hover:bg-rose-50 text-sm font-medium">Link Home Banner</a>
            </div>
        </div>
    </div>
</body>
</html>
