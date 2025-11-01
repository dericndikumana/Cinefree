<?php
session_start();
echo "<h2>Database Connection Test</h2>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=cinefree_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Test inserting a movie directly
    $sql = "INSERT INTO movies (title, description, year, rating, duration, language, content_type, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        'Test Movie ' . time(),
        'Test Description',
        2024,
        7.5,
        '2h 0m',
        'English',
        'original',
        1
    ]);
    
    if ($result) {
        echo "<p style='color: green;'>✅ Test movie inserted successfully! ID: " . $pdo->lastInsertId() . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to insert test movie</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Check if movies table exists
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM movies");
    $result = $stmt->fetch();
    echo "<p>Total movies in database: " . $result['count'] . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error counting movies: " . $e->getMessage() . "</p>";
}
?>