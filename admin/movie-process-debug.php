<?php
require_once '../includes/config.php';
requireAdminAuth();

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
echo "=== MOVIE UPLOAD DEBUG ===\n";
echo "POST Data:\n";
print_r($_POST);
echo "FILES Data:\n";
print_r($_FILES);
echo "SESSION Data:\n";
print_r($_SESSION);
echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_movie'])) {
    echo "<h3>Processing Movie Upload...</h3>";
    
    // Get form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $year = intval($_POST['year']);
    $rating = floatval($_POST['rating']);
    $duration = trim($_POST['duration']);
    $language = trim($_POST['language']);
    $content_type = trim($_POST['content_type']);
    $poster_url = isset($_POST['poster_url']) ? trim($_POST['poster_url']) : '';
    $trailer_url = isset($_POST['trailer_url']) ? trim($_POST['trailer_url']) : '';
    $is_series = isset($_POST['is_series']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $categories = isset($_POST['categories']) ? $_POST['categories'] : [];
    
    echo "<p>Title: $title</p>";
    echo "<p>Year: $year</p>";
    echo "<p>Categories: " . implode(', ', $categories) . "</p>";

    // Validate required fields
    if (empty($title) || empty($description)) {
        $error_msg = 'Please fill in all required fields (Title, Description).';
        echo "<p style='color: red;'>ERROR: $error_msg</p>";
        $_SESSION['error'] = $error_msg;
        header('Location: index.php');
        exit;
    }

    // Initialize file paths
    $poster_file_path = '';
    $movie_file_path = '';

    try {
        echo "<p>Starting file upload process...</p>";
        
        // Handle poster upload
        if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
            echo "<p>Poster file detected, attempting upload...</p>";
            $poster_file_path = uploadFile($_FILES['poster_file'], 'poster');
            echo "<p>Poster uploaded successfully: $poster_file_path</p>";
        } elseif (!empty($poster_url)) {
            echo "<p>Using poster URL: $poster_url</p>";
            // Use URL if no file uploaded
            $poster_file_path = '';
        } else {
            $error_msg = 'Please either upload a poster file or provide a poster URL.';
            echo "<p style='color: red;'>ERROR: $error_msg</p>";
            throw new Exception($error_msg);
        }
        
        // Handle movie file upload
        if (isset($_FILES['movie_file']) && $_FILES['movie_file']['error'] === UPLOAD_ERR_OK) {
            echo "<p>Movie file detected, attempting upload...</p>";
            $movie_file_path = uploadFile($_FILES['movie_file'], 'movie');
            echo "<p>Movie file uploaded successfully: $movie_file_path</p>";
        } else {
            echo "<p>No movie file uploaded or upload error: " . ($_FILES['movie_file']['error'] ?? 'No file') . "</p>";
        }

        $movieData = [
            'title' => $title,
            'description' => $description,
            'year' => $year,
            'rating' => $rating,
            'duration' => $duration,
            'language' => $language,
            'content_type' => $content_type,
            'poster_url' => $poster_url,
            'poster_file_path' => $poster_file_path,
            'trailer_url' => $trailer_url,
            'movie_file_path' => $movie_file_path,
            'is_series' => $is_series,
            'is_featured' => $is_featured,
            'created_by' => $_SESSION['admin_id']
        ];

        echo "<p>Movie data prepared:</p>";
        echo "<pre>";
        print_r($movieData);
        echo "</pre>";

        // Start transaction
        $pdo = $GLOBALS['pdo'];
        $pdo->beginTransaction();
        echo "<p>Database transaction started</p>";

        // Add movie
        echo "<p>Calling addMovie function...</p>";
        $movieId = addMovie($movieData);
        echo "<p>Movie added successfully with ID: $movieId</p>";

        // Add categories if selected
        if (!empty($categories)) {
            echo "<p>Adding categories: " . implode(', ', $categories) . "</p>";
            addMovieCategories($movieId, $categories);
            echo "<p>Categories added successfully</p>";
        }

        // Commit transaction
        $pdo->commit();
        echo "<p>Database transaction committed</p>";

        $success_msg = 'Movie "' . htmlspecialchars($title) . '" added successfully!' . 
                      ($movie_file_path ? ' Movie file uploaded.' : '') . 
                      ($poster_file_path ? ' Poster uploaded.' : '');
        
        echo "<p style='color: green;'>SUCCESS: $success_msg</p>";
        $_SESSION['success'] = $success_msg;

    } catch (Exception $e) {
        // Rollback transaction on error
        if (isset($pdo)) {
            $pdo->rollBack();
            echo "<p style='color: red;'>Database transaction rolled back due to error</p>";
        }
        $error_msg = 'Failed to add movie: ' . $e->getMessage();
        echo "<p style='color: red;'>ERROR: $error_msg</p>";
        echo "<p>Stack trace: " . $e->getTraceAsString() . "</p>";
        $_SESSION['error'] = $error_msg;
    }
    
    echo "<p>Redirecting to index.php in 5 seconds...</p>";
    echo "<script>setTimeout(function() { window.location.href = 'index.php'; }, 5000);</script>";
    // header('Location: index.php');
    exit;
}

echo "<p>No valid action detected</p>";
?>