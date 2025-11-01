<?php
require_once '../includes/config.php';
requireAdminAuth();

// Debugging configuration - only show errors on localhost
if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1' || $_SERVER['SERVER_NAME'] == 'localhost' || isset($_GET['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// Enhanced logging function
function logMovieProcess($message, $data = null) {
    $logFile = '../logs/movie_process_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message";
    
    if ($data !== null) {
        // Sanitize data for logging (remove sensitive info)
        $sanitizedData = $data;
        if (is_array($sanitizedData)) {
            unset($sanitizedData['password'], $sanitizedData['token'], $sanitizedData['csrf_token']);
        }
        $logMessage .= " - " . (is_array($sanitizedData) ? json_encode($sanitizedData) : $sanitizedData);
    }
    
    $logMessage .= " - IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $logMessage .= PHP_EOL;
    
    // Ensure logs directory exists
    $logsDir = dirname($logFile);
    if (!is_dir($logsDir)) {
        mkdir($logsDir, 0755, true);
    }
    
    error_log($logMessage, 3, $logFile);
}

// Log request for debugging
logMovieProcess("Movie process accessed", [
    'method' => $_SERVER['REQUEST_METHOD'],
    'post_keys' => array_keys($_POST),
    'files_keys' => array_keys($_FILES)
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_movie'])) {
    
    // Validate CSRF token if you have it
    if (isset($_POST['csrf_token']) && !validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid security token. Please try again.';
        header('Location: index.php');
        exit;
    }
    
    try {
        // Get and sanitize form data
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $year = intval($_POST['year'] ?? 0);
        $rating = floatval($_POST['rating'] ?? 0);
        $duration = trim($_POST['duration'] ?? '');
        $language = trim($_POST['language'] ?? '');
        $content_type = trim($_POST['content_type'] ?? '');
        $poster_url = trim($_POST['poster_url'] ?? '');
        $trailer_url = trim($_POST['trailer_url'] ?? '');
        $is_series = isset($_POST['is_series']) ? 1 : 0;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $categories = $_POST['categories'] ?? [];

        logMovieProcess("Form data received", [
            'title' => $title,
            'year' => $year,
            'is_series' => $is_series,
            'categories_count' => count($categories)
        ]);

        // Validate required fields
        if (empty($title) || empty($description)) {
            throw new Exception('Please fill in all required fields (Title, Description).');
        }

        // Validate year
        $currentYear = date('Y');
        if ($year < 1900 || $year > $currentYear + 5) {
            throw new Exception("Please enter a valid year between 1900 and " . ($currentYear + 5) . ".");
        }

        // Validate rating
        if ($rating < 0 || $rating > 10) {
            throw new Exception('Rating must be between 0 and 10.');
        }

        // Initialize file paths
        $poster_file_path = '';
        $movie_file_path = '';

        // Handle poster upload
        if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
            logMovieProcess("Processing poster file upload");
            $poster_file_path = uploadFile($_FILES['poster_file'], 'poster');
        } elseif (!empty($poster_url)) {
            logMovieProcess("Using poster URL instead of file upload");
            $poster_file_path = ''; // Using URL, not file
        } else {
            throw new Exception('Please either upload a poster file or provide a poster URL.');
        }
        
        // Handle movie file upload (optional)
        if (isset($_FILES['movie_file']) && $_FILES['movie_file']['error'] === UPLOAD_ERR_OK) {
            logMovieProcess("Processing movie file upload");
            $movie_file_path = uploadFile($_FILES['movie_file'], 'movie');
        } else {
            logMovieProcess("No movie file uploaded or upload error", [
                'error_code' => $_FILES['movie_file']['error'] ?? 'no_file'
            ]);
        }

        $movieData = [
            'title' => $title,
            'description' => $description,
            'year' => $year,
            'rating' => $rating,
            'duration' => $duration,
            'language' => $language,
            'type' => $content_type, // Changed from 'content_type' to 'type'
            'poster_url' => $poster_url,
            'poster_file_path' => $poster_file_path,
            'movie_file_path' => $movie_file_path,
            'category_id' => isset($categories[0]) ? intval($categories[0]) : null, // Use first category
            'featured' => $is_featured
        ];

        logMovieProcess("Preparing to add movie to database", [
            'has_poster_file' => !empty($poster_file_path),
            'has_movie_file' => !empty($movie_file_path),
            'categories_count' => count($categories),
            'movie_data' => $movieData
        ]);

        // Start transaction
        $pdo = $GLOBALS['pdo'];
        $pdo->beginTransaction();

        // Add movie - FIXED: Use addMovieAdmin instead of addMovie
        $movieId = addMovieAdmin($movieData);
        logMovieProcess("Movie added with ID: " . $movieId);

        // Add categories if selected - FIXED: Check if function exists
        if (!empty($categories) && function_exists('addMovieCategories')) {
            addMovieCategories($movieId, $categories);
            logMovieProcess("Categories added for movie", ['categories' => $categories]);
        }

        // Commit transaction
        $pdo->commit();

        $successMessage = 'Movie "' . htmlspecialchars($title) . '" added successfully!';
        if ($movie_file_path) $successMessage .= ' Movie file uploaded.';
        if ($poster_file_path) $successMessage .= ' Poster uploaded.';
        
        $_SESSION['success'] = $successMessage;
        logMovieProcess("Movie addition completed successfully");

    } catch (Exception $e) {
        // Rollback transaction on error
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
            logMovieProcess("Transaction rolled back due to error");
        }
        
        $errorMessage = 'Failed to add movie: ' . $e->getMessage();
        $_SESSION['error'] = $errorMessage;
        logMovieProcess("ERROR: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        // Store form data in session to repopulate form on error
        $_SESSION['form_data'] = $_POST;
    }
    
    header('Location: index.php');
    exit;
}

// Handle movie deletion
if (isset($_GET['delete'])) {
    $movieId = intval($_GET['delete']);
    
    // Validate CSRF token for deletion if you have it
    if (isset($_GET['csrf_token']) && !validateCsrfToken($_GET['csrf_token'])) {
        $_SESSION['error'] = 'Invalid security token. Please try again.';
        header('Location: index.php');
        exit;
    }
    
    logMovieProcess("Attempting to delete movie", ['movie_id' => $movieId]);
    
    try {
        $pdo = $GLOBALS['pdo'];
        
        // Get movie data to delete files
        $stmt = $pdo->prepare("SELECT title, poster_file_path, movie_file_path FROM movies WHERE id = ?");
        $stmt->execute([$movieId]);
        $movie = $stmt->fetch();
        
        if (!$movie) {
            throw new Exception('Movie not found.');
        }
        
        // Delete associated files
        $deletedFiles = [];
        if (!empty($movie['poster_file_path'])) {
            $poster_path = UPLOAD_BASE_PATH . $movie['poster_file_path'];
            if (file_exists($poster_path)) {
                if (unlink($poster_path)) {
                    $deletedFiles[] = 'poster';
                }
            }
        }
        
        if (!empty($movie['movie_file_path'])) {
            $movie_path = UPLOAD_BASE_PATH . $movie['movie_file_path'];
            if (file_exists($movie_path)) {
                if (unlink($movie_path)) {
                    $deletedFiles[] = 'movie file';
                }
            }
        }
        
        logMovieProcess("Files deleted for movie", [
            'movie_id' => $movieId,
            'files_deleted' => $deletedFiles
        ]);
        
        // Delete the movie - FIXED: Use deleteMovieAdmin
        if (function_exists('deleteMovieAdmin')) {
            $result = deleteMovieAdmin($movieId);
        } else {
            // Fallback if function doesn't exist
            $deleteMovie = $pdo->prepare("DELETE FROM movies WHERE id = ?");
            $result = $deleteMovie->execute([$movieId]);
        }
        
        if ($result) {
            $_SESSION['success'] = 'Movie "' . htmlspecialchars($movie['title']) . '" deleted successfully!';
            logMovieProcess("Movie deleted successfully", ['movie_id' => $movieId]);
        } else {
            throw new Exception('Movie not found or already deleted.');
        }
        
    } catch (Exception $e) {
        $errorMessage = 'Error deleting movie: ' . $e->getMessage();
        $_SESSION['error'] = $errorMessage;
        logMovieProcess("DELETE ERROR: " . $e->getMessage());
    }
    
    header('Location: index.php');
    exit;
}

// If no action matched, redirect to index
logMovieProcess("No valid action matched, redirecting to index");
header('Location: index.php');
exit;

// Helper function to validate CSRF token (implement this in your config.php)
function validateCsrfToken($token) {
    // Implement your CSRF validation logic here
    // This is a placeholder - you should have proper CSRF protection
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>