<?php
require_once '../includes/config.php';
requireAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_banner'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $banner_color = trim($_POST['banner_color']);
    $is_active = isset($_POST['is_active']);
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $created_by = intval($_POST['created_by']);
    
    $ad_data = [
        'title' => $title,
        'content' => $content,
        'banner_color' => $banner_color,
        'is_active' => $is_active,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'created_by' => $created_by
    ];
    
    if (addAdvertisement($ad_data)) {
        $_SESSION['success'] = "Banner advertisement saved successfully!";
    } else {
        $_SESSION['error'] = "Failed to save banner advertisement.";
    }
    
    header('Location: index.php#ads');
    exit;
}

header('Location: index.php');
exit;
?>