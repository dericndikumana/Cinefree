<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movieId = intval($_POST['movie_id']);
    $userName = trim($_POST['user_name']);
    $email = trim($_POST['email']);
    $commentText = trim($_POST['comment_text']);
    
    if (empty($userName) || empty($commentText)) {
        $_SESSION['error'] = 'Please fill in all required fields.';
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    if (addComment($movieId, $userName, $email, $commentText)) {
        $_SESSION['success'] = 'Comment posted successfully!';
    } else {
        $_SESSION['error'] = 'Failed to post comment. Please try again.';
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER'] . '#comments');
    exit;
}
?>