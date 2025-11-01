<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movieId = intval($_POST['movie_id']);
    $author = trim($_POST['author']);
    $comment = trim($_POST['comment']);
    
    if (empty($author) || empty($comment)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
        exit;
    }
    
    if (strlen($author) > 100) {
        echo json_encode(['success' => false, 'message' => 'Name is too long']);
        exit;
    }
    
    if (strlen($comment) > 1000) {
        echo json_encode(['success' => false, 'message' => 'Comment is too long']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (movie_id, author, comment) VALUES (?, ?, ?)");
        $success = $stmt->execute([$movieId, $author, $comment]);
        
        if ($success) {
            $commentId = $pdo->lastInsertId();
            echo json_encode([
                'success' => true,
                'comment' => [
                    'id' => $commentId,
                    'author' => $author,
                    'comment' => $comment,
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error saving comment']);
        }
    } catch (PDOException $e) {
        error_log("Error adding comment: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>