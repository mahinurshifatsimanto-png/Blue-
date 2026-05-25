<?php
// Automatic database installation and schema table generation script
header('Content-Type: application/json');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blue_watch_db');

try {
    // 1. Connect without DB name to run create queries
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    // 2. Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);

    // 3. Create tables
    // Admin table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL
    )");

    // Categories table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `category_name` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Movies table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `movies` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `poster_url` TEXT NOT NULL,
        `description` TEXT NOT NULL,
        `rating` DECIMAL(3,1) NOT NULL,
        `release_year` INT NOT NULL,
        `category_id` INT NOT NULL,
        `watch_link` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
    )");

    // Banners table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `banners` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `banner_image_url` TEXT NOT NULL,
        `target_movie_id` INT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`target_movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE
    )");

    // 4. Populate default data
    // Default admin: admin / admin123
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `admin`");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt_insert = $pdo->prepare("INSERT INTO `admin` (`username`, `password`) VALUES ('admin', ?)");
        $stmt_insert->execute([$hashed_password]);
    }

    // Default categories
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `categories`");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO `categories` (`id`, `category_name`) VALUES 
            (1, 'Action & Thriller'),
            (2, 'Sci-Fi & Fantasy'),
            (3, 'Drama & Romance'),
            (4, 'Comedy')
        ");
    }

    // Default movies
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `movies`");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO `movies` (`id`, `title`, `poster_url`, `description`, `rating`, `release_year`, `category_id`, `watch_link`) VALUES 
            (1, 'Interstellar', 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=500&q=80', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival under devastating earth conditions.', 8.7, 2014, 2, 'https://www.youtube.com/watch?v=zSWdZVtXT7E'),
            (2, 'The Dark Knight', 'https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?w=500&q=80', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 9.0, 2008, 1, 'https://www.youtube.com/watch?v=EXeTwQWrcwY'),
            (3, 'Inception', 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500&q=80', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 8.8, 2010, 2, 'https://www.youtube.com/watch?v=YoHD9XEInc0'),
            (4, 'The Matrix', 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=500&q=80', 'When a beautiful stranger leads computer hacker Neo to a forbidding underworld, he discovers the shocking truth--the life he knows is the elaborate deception of an evil cyber-intelligence.', 8.7, 1999, 2, 'https://www.youtube.com/watch?v=vKQi3bBA1y8'),
            (5, 'Spirited Away', 'https://images.unsplash.com/photo-1578632767115-351597cf2477?w=500&q=80', 'During her family\'s move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches, and spirits, and where humans are changed into beasts.', 8.6, 2001, 3, 'https://www.youtube.com/watch?v=ByXuk9QqQkk'),
            (6, 'Superbad', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=500&q=80', 'Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-fueled party goes awry.', 7.6, 2007, 4, 'https://www.youtube.com/watch?v=4eaZ_ade6_E')
        ");
    }

    // Default banners
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `banners`");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO `banners` (`id`, `banner_image_url`, `target_movie_id`) VALUES 
            (1, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=1080&q=80', 3),
            (2, 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=1080&q=80', 1),
            (3, 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=1080&q=80', 4)
        ");
    }

    echo json_encode(["status" => "success", "message" => "Database blue_watch_db successfully installed with default tables and records!"]);

} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Installation failed: " . $e->getMessage()]);
}
?>
