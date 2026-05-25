<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

$success = '';
$error = '';
$app_name = 'blue watch';
$support_email = 'shahanazparvin.brac78.net@gmail.com';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_name_new = trim($_POST['app_name']);
    $support_email_new = trim($_POST['support_email']);
    
    if (!empty($app_name_new) && !empty($support_email_new)) {
        $app_name = $app_name_new;
        $support_email = $support_email_new;
        $success = 'Settings applied successfully!';
    } else {
        $error = 'Please fill out all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar {
            background: linear-gradient(180deg, #DC2626 0%, #EC4899 100%);
        }
        .gradient-btn {
            background: linear-gradient(135deg, #DC2626 0%, #EC4899 100%);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex">
    
    <!-- Sidebar -->
    <div class="sidebar w-64 text-white flex flex-col justify-between">
        <div class="p-6">
            <h2 class="text-2xl font-black tracking-wide border-b border-rose-300 pb-4 mb-4">blue watch</h2>
            <nav class="space-y-4">
                <a href="index.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Dashboard</a>
                <a href="movies.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Movies</a>
                <a href="categories.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Categories</a>
                <a href="banners.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Banners</a>
                <a href="settings.php" class="block py-2 px-3 bg-white/20 rounded font-bold">Settings</a>
            </nav>
        </div>
        <div class="p-6">
            <a href="logout.php" class="block text-center py-2 bg-black/20 hover:bg-black/30 rounded text-sm font-bold">Logout</a>
            <div class="text-center text-[10px] text-white/50 mt-4">made by nasa kun</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10 max-w-2xl">
        <header class="mb-8 pb-4 border-b">
            <h1 class="text-3xl font-black text-gray-800">Application Settings</h1>
            <p class="text-gray-500 mt-1">Configure global variables for the blue watch streaming application</p>
        </header>

        <!-- Message Alerts -->
        <?php if (!empty($success)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Streaming App Name</label>
                    <input type="text" name="app_name" required 
                           value="<?php echo htmlspecialchars($app_name); ?>"
                           class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                           placeholder="e.g. blue watch">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Support Helpline Email Address</label>
                    <input type="email" name="support_email" required 
                           value="<?php echo htmlspecialchars($support_email); ?>"
                           class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                           placeholder="admin@bluewatch.com">
                </div>

                <div class="pt-4 border-t flex justify-end">
                    <button type="submit" class="gradient-btn px-8 py-3 text-white font-bold rounded-lg shadow-md hover:opacity-95 transition transform active:scale-95">
                        Save Configuration
                    </button>
                </div>
            </form>
        </div>
        <footer class="mt-12 text-center text-xs text-gray-400">
            made by nasa kun
        </footer>
    </div>
</body>
</html>
