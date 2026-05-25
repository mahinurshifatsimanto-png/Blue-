<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    if ($query !== '') {
        $stmt = $pdo->prepare("SELECT m.*, c.category_name FROM movies m JOIN categories c ON m.category_id = c.id WHERE m.title LIKE ? OR m.description LIKE ? ORDER BY m.rating DESC");
        $likeQuery = "%" . $query . "%";
        $stmt->execute([$likeQuery, $likeQuery]);
        $movies = $stmt->fetchAll();
        echo json_encode($movies);
    } else {
        echo json_encode([]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database query failed: " . $e->getMessage()]);
}
?>
