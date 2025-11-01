<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Movie ID is required']);
    exit;
}

$movieId = intval($_GET['id']);
$movie = getMovieById($movieId);

if (!$movie) {
    echo json_encode(['success' => false, 'message' => 'Movie not found']);
    exit;
}

echo json_encode([
    'success' => true,
    'movie' => $movie
]);
?>