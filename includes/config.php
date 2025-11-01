<?php
// session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'cinefree_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_NAME', 'CineFree');
define('SITE_URL', 'http://localhost/cinefree');

// Upload configuration
define('UPLOAD_BASE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/cinefree/uploads/');
define('UPLOAD_BASE_URL', SITE_URL . '/uploads/');

// Create upload directories if they don't exist
$upload_dirs = [
    'posters',
    'movies',
    'trailers'
];

foreach ($upload_dirs as $dir) {
    $dir_path = UPLOAD_BASE_PATH . $dir;
    if (!is_dir($dir_path)) {
        mkdir($dir_path, 0755, true);
    }
}

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Make $pdo available globally
    $GLOBALS['pdo'] = $pdo;
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Video MIME types for streaming
define('VIDEO_MIME_TYPES', [
    'mp4' => 'video/mp4',
    'm4v' => 'video/mp4',
    'webm' => 'video/webm',
    'ogv' => 'video/ogg',
    'avi' => 'video/x-msvideo',
    'mov' => 'video/quicktime',
    'wmv' => 'video/x-ms-wmv',
    'mkv' => 'video/x-matroska'
]);

// Include required files
require_once 'auth.php';
require_once 'functions.php';

// Create admin user if doesn't exist (with safety check)
if (function_exists('createDefaultAdmin')) {
    createDefaultAdmin();
} else {
    error_log("Warning: createDefaultAdmin function not found");
}
?>