<?php
session_start();
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM `admin` WHERE `username` = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: index.php');
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Query error: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Admin Login</title>
    <!-- Tailwind CSS CDN for elegant modern appearance -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-btn {
            background: linear-gradient(135deg, #DC2626 0%, #EC4899 100%);
        }
    </style>
</head>
<body class="bg-[#FFF0F7] min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="p-8 text-center text-white" style="background: linear-gradient(135deg, #DC2626 0%, #EC4899 100%);">
            <h1 class="text-3xl font-extrabold tracking-tight">blue watch</h1>
            <p class="text-pink-100 mt-2 font-medium">Powering admin systems</p>
        </div>
        
        <form method="POST" action="login.php" class="p-8 space-y-6">
            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                    <p class="text-sm"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#EC4899] transition duration-200"
                       placeholder="Admin username">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#EC4899] transition duration-200"
                       placeholder="••••••••">
            </div>
            
            <button type="submit" 
                    class="gradient-btn w-full py-3 text-white font-bold rounded-lg shadow-md hover:opacity-90 transform active:scale-95 transition duration-150">
                Log In
            </button>
        </form>
        <div class="px-8 pb-6 text-center text-xs text-gray-400">
            made by nasa kun
        </div>
    </div>
</body>
</html>
