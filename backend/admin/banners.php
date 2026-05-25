<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

$msg = '';
$error = '';

// Handle Banner creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_banner'])) {
    $banner_image_url = trim($_POST['banner_image_url']);
    $target_movie_id = intval($_POST['target_movie_id']);
    
    if (!empty($banner_image_url) && $target_movie_id > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO banners (banner_image_url, target_movie_id) VALUES (?, ?)");
            $stmt->execute([$banner_image_url, $target_movie_id]);
            $msg = "Featured Banner linked successfully!";
        } catch (PDOException $e) {
            $error = "Error adding banner: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all inputs correctly.";
    }
}

// Handle Banner deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
        $stmt->execute([$delete_id]);
        $msg = "Featured Banner unlinked successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting banner: " . $e->getMessage();
    }
}

// Fetch all banners
try {
    $banners = $pdo->query("SELECT b.*, m.title as movie_title FROM banners b JOIN movies m ON b.target_movie_id = m.id ORDER BY b.id DESC")->fetchAll();
    // Fetch all movies for selection dropdown
    $movies = $pdo->query("SELECT id, title FROM movies ORDER BY title ASC")->fetchAll();
} catch (PDOException $e) {
    die("Database query error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Slide Banners</title>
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
                <a href="index.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Dashboard</a>
                <a href="movies.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Movies</a>
                <a href="categories.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Categories</a>
                <a href="banners.php" class="block py-2 px-3 bg-white/20 rounded font-bold">Banners</a>
                <a href="settings.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Settings</a>
            </nav>
        </div>
        <div class="p-6">
            <a href="logout.php" class="block text-center py-2 bg-black/20 hover:bg-black/30 rounded text-sm font-bold">Logout</a>
            <div class="text-center text-[10px] text-white/50 mt-4">made by nasa kun</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <header class="mb-8 pb-4 border-b">
            <h1 class="text-3xl font-black text-gray-800">Featured Home Slide Banners</h1>
            <p class="text-gray-500 mt-1">Manage sliding banners displayed on top of Android app's dashboard</p>
        </header>

        <!-- Message Alerts -->
        <?php if (!empty($msg)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Add Banner Card -->
            <div class="h-fit bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Add New Banner Banner</h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="add_banner" value="1">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Target Linked Movie</label>
                        <select name="target_movie_id" required 
                                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
                            <option value="">Select Target Movie</option>
                            <?php foreach ($movies as $mov): ?>
                                <option value="<?php echo $mov['id']; ?>"><?php echo htmlspecialchars($mov['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Banner Image URL (Landscape representation Recommended)</label>
                        <input type="url" name="banner_image_url" required 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                               placeholder="e.g. https://images.unsplash.com/photo-...">
                    </div>

                    <button type="submit" class="w-full bg-[#EC4899] hover:bg-pink-600 text-white font-bold py-2.5 px-4 rounded-md shadow transition">
                        Link Featured Banner
                    </button>
                </form>
            </div>

            <!-- Banners Lists -->
            <div class="col-span-2 bg-white rounded-xl shadow-md p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Linked Carousel Banners</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <?php if (count($banners) === 0): ?>
                        <div class="col-span-2 py-8 text-center text-gray-400">No active homepage slide banners mapped! Make the first mapping above.</div>
                    <?php else: ?>
                        <?php foreach ($banners as $ban): ?>
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow transition duration-200 bg-gray-50 flex flex-col justify-between">
                                <img src="<?php echo htmlspecialchars($ban['banner_image_url']); ?>" alt="Banner Image" class="w-full h-36 object-cover bg-gray-200">
                                <div class="p-4 flex justify-between items-center bg-white">
                                    <div>
                                        <div class="text-xs text-gray-400 uppercase font-bold">Redirect Target</div>
                                        <div class="text-sm font-bold text-gray-800"><?php echo htmlspecialchars($ban['movie_title']); ?></div>
                                    </div>
                                    <a href="banners.php?delete=<?php echo $ban['id']; ?>" 
                                       onclick="return confirm('Do you really want to unlink this featured slider?');" 
                                       class="text-xs text-[#DC2626] font-bold border border-red-200 py-1 px-3.5 rounded hover:bg-red-50">Unlink</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <footer class="mt-12 text-center text-xs text-gray-400">
            made by nasa kun
        </footer>
    </div>
</body>
</html>
