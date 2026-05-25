<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$movie = null;
$error = '';
$success = '';

// Fetch categories for the dropdown
try {
    $categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Database query error: " . $e->getMessage());
}

if ($id !== null) {
    // Edit mode, fetch details
    try {
        $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        $movie = $stmt->fetch();
        if (!$movie) {
            die("Movie record not found.");
        }
    } catch (PDOException $e) {
        die("Database query error: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $poster_url = trim($_POST['poster_url']);
    $description = trim($_POST['description']);
    $rating = floatval($_POST['rating']);
    $release_year = intval($_POST['release_year']);
    $category_id = intval($_POST['category_id']);
    $watch_link = trim($_POST['watch_link']);
    
    if (!empty($title) && !empty($poster_url) && !empty($description) && !empty($watch_link) && $category_id > 0) {
        try {
            if ($id === null) {
                // Add Mode
                $stmt = $pdo->prepare("INSERT INTO movies (title, poster_url, description, rating, release_year, category_id, watch_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $poster_url, $description, $rating, $release_year, $category_id, $watch_link]);
                header('Location: movies.php');
                exit();
            } else {
                // Edit Mode
                $stmt = $pdo->prepare("UPDATE movies SET title = ?, poster_url = ?, description = ?, rating = ?, release_year = ?, category_id = ?, watch_link = ? WHERE id = ?");
                $stmt->execute([$title, $poster_url, $description, $rating, $release_year, $category_id, $watch_link, $id]);
                $success = 'Movie updated successfully!';
                
                // Refresh movie info
                $stmt_ref = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
                $stmt_ref->execute([$id]);
                $movie = $stmt_ref->fetch();
            }
        } catch (PDOException $e) {
            $error = 'Database entry update failed: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill out all fields. Make sure to choose a category.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - <?php echo ($id === null) ? 'Add New Movie' : 'Edit Movie'; ?></title>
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
                <a href="movies.php" class="block py-2 px-3 bg-white/20 rounded font-bold">Movies</a>
                <a href="categories.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Categories</a>
                <a href="banners.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Banners</a>
                <a href="settings.php" class="block py-2 px-3 hover:bg-white/10 rounded transition font-bold">Settings</a>
            </nav>
        </div>
        <div class="p-6">
            <a href="logout.php" class="block text-center py-2 bg-black/20 hover:bg-black/30 rounded text-sm font-bold">Logout</a>
            <div class="text-center text-[10px] text-white/50 mt-4">made by nasa kun</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10 max-w-4xl">
        <header class="flex justify-between items-center mb-8 pb-4 border-b">
            <div>
                <h1 class="text-3xl font-black text-gray-800"><?php echo ($id === null) ? 'Add New Movie' : 'Edit Movie'; ?></h1>
                <p class="text-gray-500 mt-1">Configure individual watch indices and meta-info</p>
            </div>
            <a href="movies.php" class="text-sm border border-gray-300 hover:bg-gray-100 font-bold py-2 px-4 rounded-lg">
                &larr; Back to Movies
            </a>
        </header>

        <!-- Message Alerts -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 text-sm">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Movie Title</label>
                        <input type="text" name="title" required 
                               value="<?php echo htmlspecialchars($movie ? $movie['title'] : ''); ?>"
                               class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                               placeholder="e.g. Inception">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Category / Genre</label>
                        <select name="category_id" required 
                                class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
                            <option value="">Select a Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($movie && $movie['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Rating (0.0 to 10.0)</label>
                        <input type="number" step="0.1" min="0" max="10" name="rating" required 
                               value="<?php echo htmlspecialchars($movie ? $movie['rating'] : '8.0'); ?>"
                               class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Release Year</label>
                        <input type="number" min="1900" max="2100" name="release_year" required 
                               value="<?php echo htmlspecialchars($movie ? $movie['release_year'] : date('Y')); ?>"
                               class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Watch Video Link</label>
                        <input type="url" name="watch_link" required 
                               value="<?php echo htmlspecialchars($movie ? $movie['watch_link'] : ''); ?>"
                               class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                               placeholder="https://youtube.com/watch?v=...">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Poster Image URL</label>
                    <input type="url" name="poster_url" required 
                           value="<?php echo htmlspecialchars($movie ? $movie['poster_url'] : ''); ?>"
                           class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                           placeholder="https://images.unsplash.com/photo-...">
                    <?php if ($movie && !empty($movie['poster_url'])): ?>
                        <div class="mt-2 text-xs text-gray-400">Current Poster preview:</div>
                        <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="Poster Preview" class="w-20 h-28 object-cover rounded shadow border mt-1">
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Movie Description</label>
                    <textarea name="description" rows="5" required 
                              class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                              placeholder="Write a captivating plot description..."><?php echo htmlspecialchars($movie ? $movie['description'] : ''); ?></textarea>
                </div>

                <div class="pt-4 border-t flex justify-end space-x-4">
                    <a href="movies.php" class="px-6 py-3 border rounded-lg hover:bg-gray-100 font-bold transition">Cancel</a>
                    <button type="submit" class="gradient-btn px-8 py-3 text-white font-bold rounded-lg shadow-md hover:opacity-95 transition transform active:scale-95">
                        <?php echo ($id === null) ? 'Add Movie' : 'Save Changes'; ?>
                    </button>
                </div>
            </form>
        </div>
        <footer class="mt-8 text-center text-xs text-gray-400">
            made by nasa kun
        </footer>
    </div>
</body>
</html>
