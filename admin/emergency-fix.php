<?php
require_once '../includes/config.php';
requireAdminAuth();

echo "<h2>Emergency Movie System Fix</h2>";

// Fix 1: Check and create upload directories
$upload_dirs = ['posters', 'movies', 'trailers'];
foreach ($upload_dirs as $dir) {
    $dir_path = UPLOAD_BASE_PATH . $dir;
    if (!is_dir($dir_path)) {
        if (mkdir($dir_path, 0755, true)) {
            echo "<p style='color: green;'>✅ Created directory: $dir_path</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create directory: $dir_path</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Directory exists: $dir_path</p>";
    }
    
    // Check if writable
    if (is_writable($dir_path)) {
        echo "<p style='color: green;'>✅ Directory is writable: $dir_path</p>";
    } else {
        echo "<p style='color: red;'>❌ Directory NOT writable: $dir_path</p>";
    }
}

// Fix 2: Test database insertion
echo "<h3>Testing Database Insertion</h3>";
try {
    $pdo = $GLOBALS['pdo'];
    
    $sql = "INSERT INTO movies (title, description, year, rating, duration, language, content_type, poster_url, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        'Emergency Test Movie',
        'Test description for emergency fix',
        2024,
        8.0,
        '2h 0m',
        'English',
        'original',
        'https://via.placeholder.com/300x450',
        $_SESSION['admin_id']
    ]);
    
    if ($result) {
        $movieId = $pdo->lastInsertId();
        echo "<p style='color: green;'>✅ Test movie inserted successfully! ID: $movieId</p>";
        
        // Clean up
        $pdo->exec("DELETE FROM movies WHERE id = $movieId");
        echo "<p style='color: green;'>✅ Test movie cleaned up</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

// Fix 3: Check PHP configuration
echo "<h3>PHP Configuration Check</h3>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>max_file_uploads: " . ini_get('max_file_uploads') . "</p>";
echo "<p>memory_limit: " . ini_get('memory_limit') . "</p>";

// Fix 4: Check if movie-process.php is accessible
echo "<h3>File Access Check</h3>";
if (file_exists('movie-process.php')) {
    echo "<p style='color: green;'>✅ movie-process.php exists</p>";
} else {
    echo "<p style='color: red;'>❌ movie-process.php NOT found</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Run the <a href='test-simple-form.php'>Simple Test Form</a></li>";
echo "<li>Check the browser console for JavaScript errors</li>";
echo "<li>Check Apache/PHP error logs</li>";
echo "<li>Test with different movie data</li>";
echo "</ol>";
?>