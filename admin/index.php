<?php
session_start();
require_once '../includes/config.php';
requireAdminAuth();

// Handle logout
if (isset($_GET['logout'])) {
    adminLogout();
}

$pageTitle = "Admin Dashboard";
$stats = getDashboardStats();
$movies = getAllMoviesAdmin();

// TEMPORARY DEBUG: Direct database check
echo "<!-- TEMPORARY DEBUG -->";
try {
    $pdo = $GLOBALS['pdo'];
    
    // Check total movies count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM movies");
    $totalMovies = $stmt->fetch()['total'];
    echo "<!-- Direct DB count: $totalMovies movies -->";
    
    // Check recent movies
    $stmt = $pdo->query("SELECT id, title, created_at FROM movies ORDER BY created_at DESC LIMIT 5");
    $recentMovies = $stmt->fetchAll();
    
    echo "<!-- Recent movies: -->";
    foreach ($recentMovies as $movie) {
        echo "<!-- Movie: ID={$movie['id']}, Title={$movie['title']}, Created={$movie['created_at']} -->";
    }
    
    // Check database structure
    $stmt = $pdo->query("DESCRIBE movies");
    $columns = $stmt->fetchAll();
    echo "<!-- Table columns: ";
    foreach ($columns as $col) {
        echo $col['Field'] . " ";
    }
    echo "-->";
    
} catch (Exception $e) {
    echo "<!-- DB Error: " . $e->getMessage() . " -->";
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2">
            <div class="admin-sidebar">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#dashboard" data-tab="dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#movies" data-tab="movies">
                            <i class="fas fa-film me-2"></i>Manage Movies
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#ads" data-tab="ads">
                            <i class="fas fa-bullhorn me-2"></i>Advertising
                        </a>
                    </li>
                    <?php if (isSuperAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#users" data-tab="users">
                            <i class="fas fa-users me-2"></i>User Management
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <!-- Dashboard Tab -->
            <div class="tab-content active" id="dashboard">
                <h2 class="mb-4">Admin Dashboard</h2>
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary">
                                <i class="fas fa-film"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['total_movies']; ?></h3>
                                <p>Total Movies</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-success">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo number_format($stats['total_views']); ?></h3>
                                <p>Total Views</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-warning">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['total_comments']; ?></h3>
                                <p>Total Comments</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-info">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['total_admins']; ?></h3>
                                <p>Admin Users</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addMovieModal">
                                            <i class="fas fa-plus me-2"></i>Add Movie
                                        </button>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="#movies" class="btn btn-success w-100" onclick="showTab('movies')">
                                            <i class="fas fa-list me-2"></i>View All Movies
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="#ads" class="btn btn-info w-100" onclick="showTab('ads')">
                                            <i class="fas fa-bullhorn me-2"></i>Manage Ads
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary w-100" target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i>View Site
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manage Movies Tab -->
<div class="tab-content" id="movies">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Movies</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMovieModal">
            <i class="fas fa-plus me-2"></i>Add New Movie
        </button>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <!-- DEBUG: Show movie count -->
    <div class="alert alert-info">
        <strong>Debug Info:</strong> Found <?php echo count($movies); ?> movies in database.
        <?php if (!empty($movies)): ?>
            Latest movie: "<?php echo htmlspecialchars($movies[0]['title']); ?>"
        <?php endif; ?>
    </div>
    
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Poster</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Rating</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
           <!-- In the movies table section -->
<tbody>
    <?php if (empty($movies)): ?>
        <tr>
            <td colspan="8" class="text-center">No movies found in database.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($movies as $movie): ?>
            <tr>
                <td><?php echo $movie['id']; ?></td>
                <td>
                    <?php if (!empty($movie['poster_url']) || !empty($movie['poster_file_path'])): ?>
                        <?php
                        $poster_src = !empty($movie['poster_file_path']) ? 
                            UPLOAD_BASE_URL . $movie['poster_file_path'] : 
                            $movie['poster_url'];
                        ?>
                        <img src="<?php echo htmlspecialchars($poster_src); ?>" 
                             alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                             style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-poster.jpg'">
                    <?php else: ?>
                        <div style="width: 50px; height: 70px; background: #333; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                            <i class="fas fa-film text-muted"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?php echo htmlspecialchars($movie['title']); ?></strong>
                    <br>
                    <small class="text-muted"><?php echo $movie['year']; ?> • <?php echo $movie['duration']; ?></small>
                </td>
                <td>
                    <span class="badge <?php echo ($movie['content_type'] ?? 'original') === 'original' ? 'bg-primary' : 'bg-success'; ?>">
                        <?php echo ucfirst($movie['content_type'] ?? 'original'); ?>
                    </span>
                    <?php if ($movie['is_featured'] ?? false): ?>
                        <span class="badge bg-warning">Featured</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-info"><?php echo $movie['rating'] ?? 'N/A'; ?>/10</span>
                </td>
                <td><?php echo number_format($movie['views_count'] ?? 0); ?></td>
                <td>
                    <span class="badge <?php echo ($movie['is_active'] ?? 1) ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo ($movie['is_active'] ?? 1) ? 'Active' : 'Inactive'; ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning btn-action" onclick="editMovie(<?php echo $movie['id']; ?>)">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-action" onclick="deleteMovie(<?php echo $movie['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
        </table>
    </div>
</div>
            <!-- Advertising Tab -->
<div class="tab-content" id="ads">
    <h2 class="mb-4">Advertising Management</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Site Banner Advertisement</h5>
            <p class="text-muted">This banner will appear at the top of the website for all users.</p>
            
            <form action="ad-process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Banner Title</label>
                    <input type="text" class="form-control" name="title" placeholder="Enter banner title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Banner Content</label>
                    <textarea class="form-control" name="content" rows="3" placeholder="Enter your advertisement text..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Background Color</label>
                    <input type="color" class="form-control form-control-color" name="banner_color" value="#0dcaf0">
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Start Date (Optional)</label>
                            <input type="datetime-local" class="form-control" name="start_date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">End Date (Optional)</label>
                            <input type="datetime-local" class="form-control" name="end_date">
                        </div>
                    </div>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="bannerActive" checked>
                    <label class="form-check-label" for="bannerActive">Activate Banner</label>
                </div>
                <input type="hidden" name="created_by" value="<?php echo $_SESSION['admin_id']; ?>">
                <button type="submit" name="save_banner" class="btn btn-primary">Save Banner Settings</button>
            </form>
        </div>
    </div>
</div>

            <!-- User Management Tab -->
            <?php if (isSuperAdmin()): ?>
            <div class="tab-content" id="users">
                <h2 class="mb-4">User Management</h2>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create New Admin Account</h5>
                        <form action="user-process.php" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="full_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="create_admin" class="btn btn-primary">Create Admin Account</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Movie Modal -->
<div class="modal fade" id="addMovieModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Movie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="movie-process.php" method="POST" enctype="multipart/form-data" id="movieForm">
                <div class="modal-body">
                    <!-- Debug Info -->
                    <div class="alert alert-info d-none" id="formDebug">
                        <strong>Form Debug:</strong>
                        <div id="debugContent"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Movie Title *</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter movie title" value="The Great Adventure" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Year *</label>
                                <input type="number" name="year" class="form-control" min="1900" max="2030" value="2024" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating *</label>
                                <input type="number" name="rating" class="form-control" step="0.1" min="0" max="10" value="7.5" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Duration *</label>
                                <input type="text" name="duration" class="form-control" placeholder="e.g., 2h 18m" value="2h 15m" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Poster File Upload -->
                            <div class="mb-3">
                                <label class="form-label">Poster Image</label>
                                <input type="file" name="poster_file" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp" id="posterFile">
                                <small class="text-muted">Upload movie poster (JPG, PNG, GIF, WebP - Max 5MB)</small>
                            </div>
                            
                            <!-- Movie File Upload -->
                            <div class="mb-3">
                                <label class="form-label">Movie File</label>
                                <input type="file" name="movie_file" class="form-control" accept=".mp4,.avi,.mov,.wmv,.mkv" id="movieFile">
                                <small class="text-muted">Upload movie file (MP4, AVI, MOV, WMV, MKV - Max 500MB)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Content Type *</label>
                                <select name="content_type" class="form-select" required>
                                    <option value="original" selected>Original</option>
                                    <option value="translated">Translated/Dubbed</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Language *</label>
                                <input type="text" name="language" class="form-control" placeholder="e.g., English" value="English" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Or use Poster URL (if no file upload)</label>
                                <input type="url" name="poster_url" class="form-control" placeholder="https://example.com/poster.jpg" id="posterUrl" value="https://images.unsplash.com/photo-1489599809505-7c8e1c1bf527?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter movie description..." required>A group of explorers discover a hidden civilization in the depths of the Amazon rainforest, but they soon realize they're not alone in this mysterious world. They must fight for survival while uncovering ancient secrets that could change humanity forever.</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Trailer URL (Optional)</label>
                        <input type="url" name="trailer_url" class="form-control" placeholder="https://youtube.com/watch?v=...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Categories</label>
                        <div class="row">
                            <?php
                            $categories = getCategories();
                            foreach ($categories as $category): ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categories[]" value="<?php echo $category['id']; ?>" id="cat<?php echo $category['id']; ?>">
                                        <label class="form-check-label" for="cat<?php echo $category['id']; ?>">
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_series" class="form-check-input" id="isSeries" value="1">
                                <label class="form-check-label" for="isSeries">This is a series with episodes</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_featured" class="form-check-input" id="isFeatured" value="1" checked>
                                <label class="form-check-label" for="isFeatured">Feature this movie on homepage</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_movie" class="btn btn-primary" id="submitBtn">Add Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function showTab(tabName) {
    // Update active nav link
    document.querySelectorAll('.admin-sidebar .nav-link').forEach(nav => {
        nav.classList.remove('active');
        if (nav.getAttribute('data-tab') === tabName) {
            nav.classList.add('active');
        }
    });
    
    // Show target tab
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
        if (tab.id === tabName) {
            tab.classList.add('active');
        }
    });
}

function editMovie(movieId) {
    alert('Edit functionality would open here for movie ID: ' + movieId);
    // In a real implementation, this would open an edit modal with pre-filled data
}

function deleteMovie(movieId) {
    if (confirm('Are you sure you want to delete this movie? This action cannot be undone.')) {
        window.location.href = 'movie-process.php?delete=' + movieId;
    }
}

// Tab navigation
document.querySelectorAll('.admin-sidebar .nav-link').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetTab = link.getAttribute('data-tab');
        showTab(targetTab);
    });
});

// Form validation and debugging
document.addEventListener('DOMContentLoaded', function() {
    const movieForm = document.getElementById('movieForm');
    const posterFile = document.getElementById('posterFile');
    const posterUrl = document.getElementById('posterUrl');
    
    // Show debug info when form is submitted
    movieForm.addEventListener('submit', function(e) {
        console.log('Form submission started');
        
        // Validate that either poster file or URL is provided
        if (!posterFile.files[0] && !posterUrl.value.trim()) {
            e.preventDefault();
            alert('Please either upload a poster file or provide a poster URL.');
            return;
        }
        
        // Show debug info
        const debugDiv = document.getElementById('formDebug');
        const debugContent = document.getElementById('debugContent');
        
        let debugHTML = '<strong>Form Data:</strong><br>';
        const formData = new FormData(this);
        for (let [key, value] of formData.entries()) {
            if (key === 'poster_file' || key === 'movie_file') {
                debugHTML += `${key}: ${value.name} (${value.size} bytes)<br>`;
            } else {
                debugHTML += `${key}: ${value}<br>`;
            }
        }
        
        debugContent.innerHTML = debugHTML;
        debugDiv.classList.remove('d-none');
        
        console.log('Form validation passed, submitting...');
    });
    
    // Auto-fill sample data when modal opens
    document.getElementById('addMovieModal').addEventListener('show.bs.modal', function() {
        console.log('Movie modal opened');
        
        // Ensure poster URL has a default value
        if (!posterUrl.value.trim()) {
            posterUrl.value = 'https://images.unsplash.com/photo-1489599809505-7c8e1c1bf527?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
        }
    });
    
    // Check if form has enctype attribute
    if (!movieForm.getAttribute('enctype')) {
        console.error('Form is missing enctype="multipart/form-data" attribute!');
        movieForm.setAttribute('enctype', 'multipart/form-data');
    }
});

// File upload validation
document.getElementById('posterFile').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            alert('Poster file is too large. Maximum size is 5MB.');
            e.target.value = '';
        }
    }
});

document.getElementById('movieFile').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const maxSize = 500 * 1024 * 1024; // 500MB
        if (file.size > maxSize) {
            alert('Movie file is too large. Maximum size is 500MB.');
            e.target.value = '';
        }
    }
});
</script>