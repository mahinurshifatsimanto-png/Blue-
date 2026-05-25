<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config.php';

// Handle deletion
$msg = '';
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
        $stmt->execute([$delete_id]);
        $msg = "Movie deleted successfully!";
    } catch (PDOException $e) {
        $msg = "Error deleting movie: " . $e->getMessage();
    }
}

// Fetch all movies
try {
    $stmt = $pdo->query("SELECT m.*, c.category_name FROM movies m JOIN categories c ON m.category_id = c.id ORDER BY m.id DESC");
    $movies = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blue watch - Manage Movies</title>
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
    <div class="flex-1 p-10">
        <header class="flex justify-between items-center mb-8 pb-4 border-b">
            <div>
                <h1 class="text-3xl font-black text-gray-800">All Movies</h1>
                <p class="text-gray-500 mt-1">Publish & modulate the active sliding list</p>
            </div>
            <a href="manage_movie.php" class="bg-[#DC2626] text-white font-bold py-2.5 px-5 rounded-lg shadow-md hover:bg-[#B91C1C]">
                + Add Movie
            </a>
        </header>

        <?php if (!empty($msg)): ?>
            <div class="bg-[#FFF0F7] border-l-4 border-[#EC4899] text-pink-700 p-4 rounded mb-6 font-semibold shadow-sm">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-sm font-bold uppercase border-b">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">Poster</th>
                        <th class="py-4 px-6">Title</th>
                        <th class="py-4 px-6">Category/Genre</th>
                        <th class="py-4 px-6">Rating</th>
                        <th class="py-4 px-6">Year</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600">
                    <?php if (count($movies) === 0): ?>
                        <tr>
                            <td colspan="7" class="py-8 px-6 text-center text-gray-400">No movies found. Add your first movie entry above!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($movies as $movie): ?>
                            <tr class="border-b hover:bg-gray-50 transition duration-150">
                                <td class="py-4 px-6 font-black text-gray-800 text-sm"><?php echo $movie['id']; ?></td>
                                <td class="py-4 px-6">
                                    <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="Poster" class="w-12 h-16 object-cover rounded-md border border-gray-200 shadow-sm">
                                </td>
                                <td class="py-4 px-6 font-bold text-gray-800"><?php echo htmlspecialchars($movie['title']); ?></td>
                                <td class="py-4 px-6">
                                    <span class="bg-[#FFF0F7] text-pink-600 text-xs px-2.5 py-1 rounded-full font-bold border border-pink-100">
                                        <?php echo htmlspecialchars($movie['category_name']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-black text-[#DC2626]">★ <?php echo number_format($movie['rating'], 1); ?></td>
                                <td class="py-4 px-6 font-medium"><?php echo $movie['release_year']; ?></td>
                                <td class="py-4 px-6 text-right space-x-2">
                                    <a href="manage_movie.php?id=<?php echo $movie['id']; ?>" class="inline-block text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-1.5 px-3 rounded-md transition">Edit</a>
                                    <a href="movies.php?delete=<?php echo $movie['id']; ?>" onclick="return confirm('Do you really want to delete this film record?');" class="inline-block text-sm bg-[#DC2626] hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded-md transition">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <footer class="mt-8 text-center text-xs text-gray-400">
            made by nasa kun
        </footer>
    </div>
</body>
</html>
