<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

$msg = '';
$error = '';

// Handle Category addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([$category_name]);
            $msg = "Category added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding category: " . $e->getMessage();
        }
    } else {
        $error = "Please enter a valid category name.";
    }
}

// Handle Category deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$delete_id]);
        $msg = "Category deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting category: " . $e->getMessage();
    }
}

// Fetch all categories
try {
    $categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM movies WHERE category_id = c.id) as movie_count FROM categories c ORDER BY c.id ASC")->fetchAll();
} catch (PDOException $e) {
    die("Database query error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Manage Categories</title>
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
                <a href="categories.php" class="block py-2 px-3 bg-white/20 rounded font-bold">Categories</a>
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
    <div class="flex-1 p-10">
        <header class="mb-8 pb-4 border-b">
            <h1 class="text-3xl font-black text-gray-800">Movie Categories</h1>
            <p class="text-gray-500 mt-1">Manage film genres & categorizations</p>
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
            <!-- Add Category Card -->
            <div class="h-fit bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Add New Category</h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="add_category" value="1">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Category Name</label>
                        <input type="text" name="category_name" required 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#EC4899]"
                               placeholder="e.g. Anime">
                    </div>
                    <button type="submit" class="w-full bg-[#EC4899] hover:bg-pink-600 text-white font-bold py-2 px-4 rounded-md shadow transition">
                        Create Category
                    </button>
                </form>
            </div>

            <!-- Categories List Table -->
            <div class="col-span-2 bg-white rounded-xl shadow-md p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Existing Categories</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-xs font-bold uppercase border-b">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Category Name</th>
                            <th class="py-3 px-4">Movies in Category</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        <?php if (count($categories) === 0): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">No categories recorded.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4 font-bold text-gray-700"><?php echo $cat['id']; ?></td>
                                    <td class="py-3 px-4 font-semibold text-gray-800"><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                    <td class="py-3 px-4 text-sm font-semibold text-pink-600"><?php echo $cat['movie_count']; ?> Movies</td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="categories.php?delete=<?php echo $cat['id']; ?>" 
                                           onclick="return confirm('Deleting category will also delete all associated movies inside it. Proceed?');" 
                                           class="text-[#DC2626] font-bold hover:underline py-1 px-3 text-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <footer class="mt-12 text-center text-xs text-gray-400">
            made by nasa kun
        </footer>
    </div>
</body>
</html>
