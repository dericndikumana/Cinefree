<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields.';
        header('Location: login.php');
        exit;
    }
    
    if (adminLogin($email, $password)) {
        $_SESSION['success'] = 'Login successful! Welcome back.';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Invalid email or password. Please try again.';
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>