<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$category_id = isset($_GET['cat']) ? intval($_GET['cat']) : null;

try {
    if ($id !== null) {
        $stmt = $pdo->prepare("SELECT m.*, c.category_name FROM movies m JOIN categories c ON m.category_id = c.id WHERE m.id = ?");
        $stmt->execute([$id]);
        $movie = $stmt->fetch();
        
        if ($movie) {
            echo json_encode($movie);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Movie not found"]);
        }
    } elseif ($category_id !== null) {
        $stmt = $pdo->prepare("SELECT m.*, c.category_name FROM movies m JOIN categories c ON m.category_id = c.id WHERE m.category_id = ? ORDER BY m.id DESC");
        $stmt->execute([$category_id]);
        $movies = $stmt->fetchAll();
        echo json_encode($movies);
    } else {
        $stmt = $pdo->query("SELECT m.*, c.category_name FROM movies m JOIN categories c ON m.category_id = c.id ORDER BY m.id DESC");
        $movies = $stmt->fetchAll();
        echo json_encode($movies);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database query failed: " . $e->getMessage()]);
}
?>
