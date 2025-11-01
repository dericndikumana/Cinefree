<?php
// Core Movie Functions
function getMovieById($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting movie by ID: " . $e->getMessage());
        return false;
    }
}

function getMovies($filters = []) {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM movies WHERE is_active = 1";
        $params = [];
        
        if (isset($filters['type'])) {
            $sql .= " AND content_type = ?";
            $params[] = $filters['type'];
        }
        
        if (isset($filters['category'])) {
            // If you have categories working, keep this, otherwise remove
            $sql .= " AND category_id IN (SELECT id FROM categories WHERE slug = ?)";
            $params[] = $filters['category'];
        }
        
        if (isset($filters['search'])) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $movies = $stmt->fetchAll();
        
        error_log("getMovies found: " . count($movies) . " movies");
        return $movies;
        
    } catch (PDOException $e) {
        error_log("Error getting movies: " . $e->getMessage());
        return [];
    }
}

function getFeaturedMovies($limit = 8) {
    global $pdo;
    
    try {
        // Try to get featured movies first
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE m.is_featured = 1 
            ORDER BY m.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        $featuredMovies = $stmt->fetchAll();
        
        // If no featured movies, get recent movies instead
        if (empty($featuredMovies)) {
            error_log("No featured movies found, getting recent movies instead");
            $stmt = $pdo->prepare("
                SELECT m.*, c.name as category_name 
                FROM movies m 
                LEFT JOIN categories c ON m.category_id = c.id 
                ORDER BY m.created_at DESC 
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            $featuredMovies = $stmt->fetchAll();
        }
        
        error_log("getFeaturedMovies returning: " . count($featuredMovies) . " movies");
        return $featuredMovies;
        
    } catch (PDOException $e) {
        error_log("Error in getFeaturedMovies: " . $e->getMessage());
        
        // Fallback: simple query without JOIN
        try {
            $stmt = $pdo->prepare("SELECT * FROM movies ORDER BY created_at DESC LIMIT ?");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (Exception $e2) {
            error_log("Fallback also failed: " . $e2->getMessage());
            return [];
        }
    }
}

function getRecentMovies($limit = 12) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            ORDER BY m.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting recent movies: " . $e->getMessage());
        return [];
    }
}

function getCategories() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting categories: " . $e->getMessage());
        return [];
    }
}

function getMoviesByCategory($categorySlug, $limit = 8) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE c.slug = ? 
            ORDER BY m.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$categorySlug, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting movies by category: " . $e->getMessage());
        return [];
    }
}

function getMovieComments($movieId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM comments 
            WHERE movie_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting movie comments: " . $e->getMessage());
        return [];
    }
}

function incrementViewCount($movieId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE movies SET views_count = views_count + 1 WHERE id = ?");
        $stmt->execute([$movieId]);
        return true;
    } catch (PDOException $e) {
        error_log("Error incrementing view count: " . $e->getMessage());
        return false;
    }
}

function getRelatedMovies($movieId, $limit = 6) {
    global $pdo;
    
    try {
        // Get current movie's category
        $currentMovie = getMovieById($movieId);
        if (!$currentMovie) {
            return [];
        }
        
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE m.id != ? AND m.category_id = ? 
            ORDER BY RAND() 
            LIMIT ?
        ");
        $stmt->execute([$movieId, $currentMovie['category_id'], $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting related movies: " . $e->getMessage());
        return [];
    }
}

// File upload function
function uploadFile($file, $type = 'poster') {
    $allowed_types = [
        'poster' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'movie' => ['mp4', 'avi', 'mov', 'wmv', 'mkv'],
        'trailer' => ['mp4', 'avi', 'mov', 'wmv']
    ];
    
    $max_sizes = [
        'poster' => 5 * 1024 * 1024, // 5MB
        'movie' => 500 * 1024 * 1024, // 500MB
        'trailer' => 100 * 1024 * 1024 // 100MB
    ];
    
    $upload_dirs = [
        'poster' => 'posters/',
        'movie' => 'movies/',
        'trailer' => 'trailers/'
    ];
    
    if (!isset($allowed_types[$type])) {
        throw new Exception('Invalid file type');
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive in HTML form',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
        ];
        throw new Exception($error_messages[$file['error']] ?? 'Unknown upload error');
    }
    
    // Check file size
    if ($file['size'] > $max_sizes[$type]) {
        throw new Exception('File too large. Maximum size: ' . ($max_sizes[$type] / (1024 * 1024)) . 'MB');
    }
    
    // Get file extension
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Check if extension is allowed
    if (!in_array($file_extension, $allowed_types[$type])) {
        throw new Exception('Invalid file format. Allowed: ' . implode(', ', $allowed_types[$type]));
    }
    
    // Generate unique filename
    $original_name = pathinfo($file['name'], PATHINFO_FILENAME);
    $filename = $original_name . '_' . uniqid() . '.' . $file_extension;
    $upload_path = UPLOAD_BASE_PATH . $upload_dirs[$type] . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        throw new Exception('Failed to move uploaded file');
    }
    
    return $upload_dirs[$type] . $filename;
}

// Advertisement Functions
function getActiveAd() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM advertisements 
            WHERE is_active = 1 AND position = 'top_banner'
            AND (start_date IS NULL OR start_date <= NOW()) 
            AND (end_date IS NULL OR end_date >= NOW()) 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting active ad: " . $e->getMessage());
        return false;
    }
}

function addAdvertisement($data) {
    global $pdo;
    
    try {
        // Deactivate all other banners first
        $deactivateSql = "UPDATE advertisements SET is_active = 0 WHERE position = 'top_banner'";
        $pdo->exec($deactivateSql);
        
        $sql = "INSERT INTO advertisements (title, content, banner_color, position, is_active, start_date, end_date, created_by) 
                VALUES (?, ?, ?, 'top_banner', ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['content'],
            $data['banner_color'],
            $data['is_active'] ? 1 : 0,
            $data['start_date'] ?? null,
            $data['end_date'] ?? null,
            $data['created_by']
        ]);
    } catch (PDOException $e) {
        error_log("Error adding advertisement: " . $e->getMessage());
        return false;
    }
}

// Utility Functions
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

function getVideoDuration($filePath) {
    if (!file_exists($filePath)) {
        return 'N/A';
    }
    
    // This is a simplified version - you might want to use FFmpeg for accurate duration
    $size = filesize($filePath);
    if ($size > 0) {
        // Very rough estimation - 1MB ≈ 1 minute for compressed video
        $minutes = round($size / (1024 * 1024));
        return $minutes > 60 ? 
            floor($minutes / 60) . 'h ' . ($minutes % 60) . 'm' : 
            $minutes . 'm';
    }
    
    return 'N/A';
}

// Generate sidebar movie card HTML
function generateSidebarMovieCard($movie) {
    $poster = !empty($movie['poster_file_path']) ? 
        UPLOAD_BASE_URL . $movie['poster_file_path'] : 
        (!empty($movie['poster_url']) ? $movie['poster_url'] : 'assets/images/default-poster.jpg');
    
    $rating = number_format($movie['rating'], 1);
    $title = htmlspecialchars($movie['title']);
    $year = $movie['year'];
    $movie_id = $movie['id'];
    
    return "
    <div class='movie-card-sidebar' onclick='loadMovie($movie_id)' data-movie-id='$movie_id'>
        <img src='$poster' alt='$title' class='movie-poster-sidebar' onerror=\"this.src='assets/images/default-poster.jpg'\">
        <div class='movie-info-sidebar'>
            <h4 class='movie-title-sidebar'>$title</h4>
            <div class='movie-meta-sidebar'>
                <span class='movie-year-sidebar'>$year</span>
                <span class='movie-rating-sidebar'>$rating</span>
            </div>
        </div>
    </div>";
}

// Search movies with advanced filters
function searchMovies($query, $filters = []) {
    global $pdo;
    
    $sql = "SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE (m.title LIKE ? OR m.description LIKE ? OR m.cast LIKE ?)";
    
    $searchTerm = "%$query%";
    $params = [$searchTerm, $searchTerm, $searchTerm];
    
    if (!empty($filters['type'])) {
        $sql .= " AND m.content_type = ?";
        $params[] = $filters['type'];
    }
    
    if (!empty($filters['category'])) {
        $sql .= " AND c.slug = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['year'])) {
        $sql .= " AND m.year = ?";
        $params[] = $filters['year'];
    }
    
    $sql .= " ORDER BY m.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get popular categories with movie counts
function getPopularCategories($limit = 6) {
    global $pdo;
    
    $sql = "SELECT c.*, COUNT(m.id) as movie_count 
            FROM categories c 
            LEFT JOIN movies m ON c.id = m.category_id 
            GROUP BY c.id 
            ORDER BY movie_count DESC 
            LIMIT " . intval($limit);
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

// Get similar movies based on categories
function getSimilarMovies($movieId, $limit = 6) {
    global $pdo;
    
    $sql = "SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE m.id != ? AND m.category_id = (
                SELECT category_id FROM movies WHERE id = ?
            )
            ORDER BY RAND() 
            LIMIT " . intval($limit);
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$movieId, $movieId]);
    return $stmt->fetchAll();
}

// Get movie statistics for admin
function getMovieStatistics() {
    global $pdo;
    
    $stats = [];
    
    // Total movies by type
    $stmt = $pdo->query("SELECT content_type, COUNT(*) as count FROM movies GROUP BY content_type");
    $stats['by_type'] = $stmt->fetchAll();
    
    // Movies by year
    $stmt = $pdo->query("SELECT year, COUNT(*) as count FROM movies GROUP BY year ORDER BY year DESC");
    $stats['by_year'] = $stmt->fetchAll();
    
    // Top viewed movies
    $stmt = $pdo->query("SELECT title, views_count FROM movies ORDER BY views_count DESC LIMIT 10");
    $stats['top_viewed'] = $stmt->fetchAll();
    
    return $stats;
}

// Add comment function
function addComment($movieId, $author, $comment) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (movie_id, author, comment) VALUES (?, ?, ?)");
        return $stmt->execute([$movieId, $author, $comment]);
    } catch (PDOException $e) {
        error_log("Error adding comment: " . $e->getMessage());
        return false;
    }
}

// Admin Dashboard Functions
function getDashboardStats() {
    global $pdo;
    
    $stats = [];
    
    try {
        // Total movies
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM movies");
        $stats['total_movies'] = $stmt->fetch()['total'];
        
        // Total views - using views_count
        $stmt = $pdo->query("SELECT SUM(views_count) as total FROM movies");
        $stats['total_views'] = $stmt->fetch()['total'] ?: 0;
        
        // Total comments
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM comments");
        $stats['total_comments'] = $stmt->fetch()['total'];
        
        // Total admins
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM admins WHERE is_active = 1");
        $stats['total_admins'] = $stmt->fetch()['total'];
        
        error_log("Dashboard Stats - Movies: " . $stats['total_movies'] . ", Views: " . $stats['total_views']);
        
    } catch (PDOException $e) {
        error_log("Error getting dashboard stats: " . $e->getMessage());
        $stats = [
            'total_movies' => 0,
            'total_views' => 0,
            'total_comments' => 0,
            'total_admins' => 0
        ];
    }
    
    return $stats;
}

function getAllMoviesAdmin() {
    global $pdo;
    
    try {
        // Use the correct column names from your database
        $stmt = $pdo->query("SELECT * FROM movies ORDER BY id DESC");
        $movies = $stmt->fetchAll();
        
        error_log("getAllMoviesAdmin: Found " . count($movies) . " movies");
        
        return $movies;
        
    } catch (PDOException $e) {
        error_log("ERROR in getAllMoviesAdmin: " . $e->getMessage());
        return [];
    }
}

// Movie Management Functions for Admin
function addMovieAdmin($data) {
    global $pdo;
    
    try {
        $sql = "INSERT INTO movies (
            title, description, year, rating, duration, language, content_type, 
            poster_url, poster_file_path, movie_file_path, 
            is_featured, views_count, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([
            $data['title'],
            $data['description'],
            $data['year'],
            $data['rating'],
            $data['duration'],
            $data['language'],
            $data['type'], // This maps to content_type in DB
            $data['poster_url'] ?? '',
            $data['poster_file_path'] ?? '',
            $data['movie_file_path'] ?? '',
            $data['featured'] ? 1 : 0
        ]);
        
        error_log("addMovieAdmin executed: " . ($success ? 'success' : 'failed'));
        if ($success) {
            error_log("New movie ID: " . $pdo->lastInsertId());
        }
        
        return $success ? $pdo->lastInsertId() : false;
        
    } catch (PDOException $e) {
        error_log("Error adding movie: " . $e->getMessage());
        return false;
    }
}

function updateMovieAdmin($id, $data) {
    global $pdo;
    
    try {
        $sql = "UPDATE movies SET title = ?, description = ?, year = ?, rating = ?, duration = ?, language = ?, content_type = ?, poster_url = ?, poster_file_path = ?, movie_file_path = ?, category_id = ?, is_featured = ?, updated_at = NOW() WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['year'],
            $data['rating'],
            $data['duration'],
            $data['language'],
            $data['type'],
            $data['poster_url'] ?? '',
            $data['poster_file_path'] ?? '',
            $data['movie_file_path'] ?? '',
            $data['category_id'] ?? null,
            $data['featured'] ? 1 : 0,
            $id
        ]);
        
    } catch (PDOException $e) {
        error_log("Error updating movie: " . $e->getMessage());
        return false;
    }
}

function deleteMovieAdmin($id) {
    global $pdo;
    
    try {
        // Get movie data to delete files
        $movie = getMovieById($id);
        if ($movie) {
            // Delete associated files
            if (!empty($movie['poster_file_path'])) {
                $poster_path = UPLOAD_BASE_PATH . $movie['poster_file_path'];
                if (file_exists($poster_path)) {
                    unlink($poster_path);
                }
            }
            if (!empty($movie['movie_file_path'])) {
                $movie_path = UPLOAD_BASE_PATH . $movie['movie_file_path'];
                if (file_exists($movie_path)) {
                    unlink($movie_path);
                }
            }
        }
        
        // Delete movie from database
        $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
        return $stmt->execute([$id]);
        
    } catch (PDOException $e) {
        error_log("Error deleting movie: " . $e->getMessage());
        return false;
    }
}

// Get movies with pagination
function getMoviesPaginated($page = 1, $perPage = 12, $filters = []) {
    global $pdo;
    
    $offset = ($page - 1) * $perPage;
    
    $sql = "SELECT m.*, c.name as category_name 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['type'])) {
        $sql .= " AND m.content_type = ?";
        $params[] = $filters['type'];
    }
    
    if (!empty($filters['category'])) {
        $sql .= " AND c.slug = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (m.title LIKE ? OR m.description LIKE ? OR c.name LIKE ?)";
        $searchTerm = "%{$filters['search']}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $sql .= " ORDER BY m.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $perPage;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get total movies count for pagination
function getTotalMoviesCount($filters = []) {
    global $pdo;
    
    $sql = "SELECT COUNT(*) as total 
            FROM movies m 
            LEFT JOIN categories c ON m.category_id = c.id 
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['type'])) {
        $sql .= " AND m.content_type = ?";
        $params[] = $filters['type'];
    }
    
    if (!empty($filters['category'])) {
        $sql .= " AND c.slug = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (m.title LIKE ? OR m.description LIKE ? OR c.name LIKE ?)";
        $searchTerm = "%{$filters['search']}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    return $result['total'] ?? 0;
}
?>