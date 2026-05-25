<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../config.php';

try {
    // Select banners with basic movie titles and details if needed
    $stmt = $pdo->query("SELECT b.*, m.title as movie_title, m.rating as movie_rating FROM banners b JOIN movies m ON b.target_movie_id = m.id ORDER BY b.id DESC");
    $banners = $stmt->fetchAll();
    echo json_encode($banners);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database query failed: " . $e->getMessage()]);
}
?>
