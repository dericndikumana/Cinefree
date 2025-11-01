<?php
require_once 'includes/config.php';

$filters = [];
if (isset($_GET['type'])) {
    $filters['type'] = $_GET['type'];
}
if (isset($_GET['category'])) {
    $filters['category'] = $_GET['category'];
}
if (isset($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}

// Get movies data using the updated functions
$movies = getMovies($filters);
$featuredMovies = getFeaturedMovies(8);
$categories = getCategories();
$recentMovies = getRecentMovies(12);

// Get movies by categories for sliders
$categoryMovies = [];
foreach ($categories as $category) {
    $categoryMovies[$category['name']] = getMoviesByCategory($category['slug'], 8);
}

$pageTitle = "Stream Movies & Trailers";
?>

<?php include 'includes/header.php'; ?>

<!-- Search Section -->
<section class="search-section py-4 bg-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form method="GET" class="search-form">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="Search for movies..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Category Filters -->
        <?php if (!isset($_GET['search'])): ?>
        <div class="row mt-3">
            <div class="col-12">
                <div class="quick-filters text-center">
                    <small class="text-muted me-3">Quick Filters:</small>
                    <?php foreach (array_slice($categories, 0, 6) as $category): ?>
                        <a href="?category=<?php echo $category['slug']; ?>" class="btn btn-sm btn-outline-light me-2 mb-2">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Content Type Tabs -->
<div class="container mt-4">
    <ul class="nav nav-pills mb-4" id="contentTypeTabs">
        <li class="nav-item">
            <a class="nav-link <?php echo (!isset($_GET['type']) || $_GET['type'] == 'original') ? 'active' : ''; ?>" 
               href="?type=original">Original Movies</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'translated') ? 'active' : ''; ?>" 
               href="?type=translated">Translated/Dubbed Movies</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($_GET['search'])) ? 'active' : ''; ?>" 
               href="./">All Movies</a>
        </li>
    </ul>
</div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container-fluid px-0">
        <div class="hero-content text-center">
            <h1 class="display-4 fw-bold mb-4">Unlimited Movie Entertainment</h1>
            <p class="lead mb-4">Stream thousands of movie trailers and previews for free</p>
            <a href="#featured" class="btn btn-primary btn-lg">
                <i class="fas fa-play me-2"></i>Explore Movies
            </a>
        </div>
    </div>
</section>

<!-- Search Results -->
<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">
            Search Results for: "<?php echo htmlspecialchars($_GET['search']); ?>"
            <small class="text-muted">(<?php echo count($movies); ?> results)</small>
        </h2>
        <?php if (empty($movies)): ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4>No movies found</h4>
                <p class="text-muted">Try different keywords or browse all movies</p>
                <a href="./" class="btn btn-primary">View All Movies</a>
            </div>
        <?php else: ?>
            <div class="row" id="searchResults">
                <?php foreach ($movies as $movie): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                        <?php include 'includes/movie-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Featured Movies -->
<?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
<section class="py-5" id="featured">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Featured Movies</h2>
            <a href="./" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="row">
            <?php if (empty($featuredMovies)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No featured movies available.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredMovies as $movie): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                        <?php include 'includes/movie-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Category Sliders -->
<?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
<?php foreach ($categoryMovies as $categoryName => $moviesInCategory): ?>
    <?php if (!empty($moviesInCategory)): ?>
    <section class="py-4 category-slider">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="category-title"><?php echo htmlspecialchars($categoryName); ?></h3>
                <?php
                $categorySlug = '';
                foreach ($categories as $cat) {
                    if ($cat['name'] === $categoryName) {
                        $categorySlug = $cat['slug'];
                        break;
                    }
                }
                ?>
                <a href="?category=<?php echo $categorySlug; ?>" class="btn btn-outline-primary btn-sm">
                    View All <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="category-movies">
                <div class="row flex-nowrap overflow-auto pb-3" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <?php foreach ($moviesInCategory as $movie): ?>
                        <div class="col-8 col-sm-6 col-md-4 col-lg-3 col-xl-2 flex-shrink-0 pe-3">
                            <?php include 'includes/movie-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>

<!-- Recent Movies -->
<?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
<section class="py-5 bg-dark">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Recently Added</h2>
            <a href="./" class="btn btn-outline-light btn-sm">View All</a>
        </div>
        <div class="row">
            <?php if (empty($recentMovies)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No movies available.</p>
                </div>
            <?php else: ?>
                <?php foreach ($recentMovies as $movie): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                        <?php include 'includes/movie-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- All Movies Grid -->
<?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">
            <?php
            if (isset($_GET['type'])) {
                echo 'All ' . ucfirst($_GET['type']) . ' Movies';
            } elseif (isset($_GET['category'])) {
                $categoryName = '';
                foreach ($categories as $cat) {
                    if ($cat['slug'] == $_GET['category']) {
                        $categoryName = $cat['name'];
                        break;
                    }
                }
                echo 'Movies in ' . htmlspecialchars($categoryName);
            } else {
                echo 'All Movies';
            }
            ?>
        </h2>
        <div class="row">
            <?php if (empty($movies)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No movies found.</p>
                    <a href="./" class="btn btn-primary">View All Movies</a>
                </div>
            <?php else: ?>
                <?php foreach ($movies as $movie): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">
                        <?php include 'includes/movie-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Modern Movie Detail Modal -->
<div class="modal fade" id="movieModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <!-- Modal Header with Background -->
            <div class="modal-header-custom">
                <div class="header-background" id="modalHeaderBg"></div>
                <div class="header-content">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    <div class="movie-header-info">
                        <h2 class="movie-modal-title" id="movieModalTitle">Movie Title</h2>
                        <div class="movie-quick-info">
                            <span class="rating"><i class="fas fa-star"></i> <span id="modalRating">7.5</span></span>
                            <span class="year" id="modalYear">2024</span>
                            <span class="duration" id="modalDuration">2h 15m</span>
                            <span class="type" id="modalType">Original</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body-custom">
                <div class="container-fluid">
                    <div class="row g-4">
                        <!-- Left Column: Movie Details -->
                        <div class="col-lg-8">
                            <div class="movie-detail-content">
                                <!-- Video Player Section -->
                                <div class="video-section mb-4">
                                    <div class="video-container">
                                        <video id="mainVideoPlayer" controls class="w-100" style="display: none;">
                                            <source id="videoSource" src="" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <div id="videoPlaceholder" class="video-placeholder-modern">
                                            <div class="placeholder-content">
                                                <i class="fas fa-play-circle"></i>
                                                <h4>Ready to Watch</h4>
                                                <p>Click play to start streaming</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Movie Information -->
                                <div class="movie-info-section" id="movieInfoSection">
                                    <!-- Content loaded from movie-details.php -->
                                    <div class="loading-state">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p>Loading movie details...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Sidebar -->
                        <div class="col-lg-4">
                            <div class="movie-sidebar">
                                <!-- Action Buttons -->
                                <div class="action-buttons mb-4">
                                    <button class="btn btn-primary btn-watch w-100 mb-2">
                                        <i class="fas fa-play me-2"></i>Watch Now
                                    </button>
                                    <div class="btn-group w-100">
                                        <button class="btn btn-outline-secondary">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary">
                                            <i class="fas fa-bookmark"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary">
                                            <i class="fas fa-share"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Movie Stats -->
                                <div class="movie-stats card-modern mb-4">
                                    <h6 class="stats-title">Movie Stats</h6>
                                    <div class="stats-grid">
                                        <div class="stat-item">
                                            <i class="fas fa-eye"></i>
                                            <span class="stat-value" id="modalViews">5</span>
                                            <span class="stat-label">Views</span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-clock"></i>
                                            <span class="stat-value" id="modalDuration2">2h 15m</span>
                                            <span class="stat-label">Duration</span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-star"></i>
                                            <span class="stat-value" id="modalRating2">7.5</span>
                                            <span class="stat-label">Rating</span>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-calendar"></i>
                                            <span class="stat-value" id="modalYear2">2024</span>
                                            <span class="stat-label">Year</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Related Movies -->
                                <div class="related-movies card-modern">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="section-title-sm">More Movies</h6>
                                        <span class="badge bg-primary" id="relatedCount">0</span>
                                    </div>
                                    <div class="related-movies-list" id="relatedMoviesContainer">
                                        <div class="loading-state-sm">
                                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                            <span>Loading movies...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<style>
/* Modern Modal Styles */
.modal-content {
    background: #0f1419;
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

/* Header Section */
.modal-header-custom {
    position: relative;
    padding: 0;
    border: none;
}

.header-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 200px;
    background: linear-gradient(135deg, #1a1f25 0%, #2a3f5f 100%);
    opacity: 0.8;
}

.header-content {
    position: relative;
    padding: 30px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, transparent 100%);
}

.btn-close-white {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 50%;
    padding: 8px;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.btn-close-white:hover {
    opacity: 1;
    background: rgba(255,255,255,0.2);
    transform: scale(1.1);
}

.movie-header-info {
    margin-top: 40px;
}

.movie-modal-title {
    color: white;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.5);
}

.movie-quick-info {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    color: rgba(255,255,255,0.8);
}

.movie-quick-info span {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
}

.movie-quick-info .rating {
    color: #ffd700;
}

/* Modal Body */
.modal-body-custom {
    padding: 30px;
    background: #0f1419;
}

/* Video Section */
.video-container {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #000;
}

.video-placeholder-modern {
    background: linear-gradient(135deg, #1a1f25 0%, #2d2d2d 100%);
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed #3a5f8a;
}

.placeholder-content {
    text-align: center;
    color: #a0a0a0;
}

.placeholder-content i {
    font-size: 3rem;
    color: #3a5f8a;
    margin-bottom: 15px;
}

.placeholder-content h4 {
    color: #e5e5e5;
    margin-bottom: 5px;
}

#mainVideoPlayer {
    border-radius: 12px;
    background: #000;
}

/* Movie Info Section */
.movie-detail-content {
    color: #e5e5e5;
}

.loading-state {
    text-align: center;
    padding: 40px;
    color: #a0a0a0;
}

/* Sidebar Styles */
.movie-sidebar {
    position: sticky;
    top: 20px;
}

.action-buttons .btn-watch {
    background: linear-gradient(135deg, #e50914, #ff1a1a);
    border: none;
    padding: 12px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.action-buttons .btn-watch:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(229, 9, 20, 0.4);
}

.btn-outline-secondary {
    border-color: #2a2f35;
    color: #a0a0a0;
    flex: 1;
}

.btn-outline-secondary:hover {
    border-color: #3a5f8a;
    color: #e5e5e5;
    background: rgba(58, 95, 138, 0.1);
}

/* Card Modern */
.card-modern {
    background: rgba(30, 35, 40, 0.6);
    border: 1px solid #2a2f35;
    border-radius: 12px;
    padding: 20px;
    backdrop-filter: blur(10px);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.stat-item {
    text-align: center;
    padding: 10px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-2px);
}

.stat-item i {
    font-size: 1.2rem;
    color: #3a5f8a;
    margin-bottom: 5px;
}

.stat-value {
    display: block;
    font-size: 1.1rem;
    font-weight: 600;
    color: #ffffff;
}

.stat-label {
    font-size: 0.8rem;
    color: #a0a0a0;
}

/* Related Movies */
.section-title-sm {
    color: #e5e5e5;
    font-size: 0.9rem;
    font-weight: 600;
    margin: 0;
}

.related-movies-list {
    max-height: 400px;
    overflow-y: auto;
}

.related-movie-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 8px;
    background: rgba(255,255,255,0.05);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid transparent;
}

.related-movie-item:hover {
    background: rgba(255,255,255,0.1);
    border-color: #3a5f8a;
    transform: translateX(5px);
}

.related-movie-item.active {
    background: rgba(58, 95, 138, 0.2);
    border-color: #3a5f8a;
}

.related-movie-poster {
    width: 50px;
    height: 60px;
    border-radius: 6px;
    object-fit: cover;
    flex-shrink: 0;
}

.related-movie-info {
    flex: 1;
    min-width: 0;
}

.related-movie-title {
    color: #e5e5e5;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.related-movie-meta {
    display: flex;
    gap: 8px;
    font-size: 0.75rem;
    color: #a0a0a0;
}

.loading-state-sm {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    color: #a0a0a0;
    font-size: 0.85rem;
}

/* Scrollbar Styling */
.related-movies-list::-webkit-scrollbar {
    width: 4px;
}

.related-movies-list::-webkit-scrollbar-track {
    background: #1a1f25;
    border-radius: 2px;
}

.related-movies-list::-webkit-scrollbar-thumb {
    background: #3a5f8a;
    border-radius: 2px;
}

/* Responsive Design */
@media (max-width: 992px) {
    .movie-modal-title {
        font-size: 2rem;
    }
    
    .video-placeholder-modern {
        height: 250px;
    }
    
    .header-content {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .modal-body-custom {
        padding: 20px;
    }
    
    .movie-modal-title {
        font-size: 1.5rem;
    }
    
    .movie-quick-info {
        gap: 10px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .modal-dialog {
        margin: 10px;
    }
    
    .header-background {
        height: 150px;
    }
    
    .video-placeholder-modern {
        height: 200px;
    }
    
    .placeholder-content i {
        font-size: 2rem;
    }
}

/* Movie Card Hover Effects */
.movie-card {
    transition: all 0.3s ease;
}

.movie-card:hover {
    transform: translateY(-5px);
}

/* Category Slider Styles */
.category-slider .row {
    scroll-behavior: smooth;
}

.category-slider .row::-webkit-scrollbar {
    display: none;
}

/* Hero Section Styles */
.hero-section {
    background: linear-gradient(135deg, #1a1f25 0%, #2a3f5f 100%);
    padding: 80px 0;
    color: white;
}

.hero-content h1 {
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

/* Section Titles */
.section-title {
    color: #e5e5e5;
    font-weight: 600;
    border-bottom: 2px solid #3a5f8a;
    padding-bottom: 10px;
}

.category-title {
    color: #e5e5e5;
    font-weight: 600;
}
</style>

<script>
// Global variable for base URL
const UPLOAD_BASE_URL = '<?php echo UPLOAD_BASE_URL; ?>';

function showMovieDetails(movieId) {
    // Show loading state
    document.getElementById('movieInfoSection').innerHTML = `
        <div class="loading-state">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Loading movie details...</p>
        </div>
    `;
    
    // Reset video player
    const videoPlayer = document.getElementById('mainVideoPlayer');
    const videoSource = document.getElementById('videoSource');
    const videoPlaceholder = document.getElementById('videoPlaceholder');
    
    videoSource.src = '';
    videoPlayer.style.display = 'none';
    if (videoPlaceholder) videoPlaceholder.style.display = 'flex';
    
    // Load movie details
    fetch('movie-details.php?id=' + movieId)
        .then(response => response.text())
        .then(html => {
            document.getElementById('movieInfoSection').innerHTML = html;
            
            // Update header information
            updateModalHeader(movieId);
            
            // Load related movies
            loadRelatedMovies(movieId);
            
            // Update video source
            updateVideoPlayer(movieId);
            
            // Show modal
            const movieModal = new bootstrap.Modal(document.getElementById('movieModal'));
            movieModal.show();
        })
        .catch(error => {
            console.error('Error loading movie details:', error);
            showErrorState('Error loading movie details. Please try again.');
        });
}

function updateModalHeader(movieId) {
    // Fetch additional movie data for header
    fetch('ajax/get-movie-data.php?id=' + movieId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const movie = data.movie;
                
                // Update title
                document.getElementById('movieModalTitle').textContent = movie.title;
                
                // Update quick info
                if (document.getElementById('modalRating')) {
                    document.getElementById('modalRating').textContent = movie.rating || 'N/A';
                    document.getElementById('modalRating2').textContent = movie.rating || 'N/A';
                }
                if (document.getElementById('modalYear')) {
                    document.getElementById('modalYear').textContent = movie.year || 'N/A';
                    document.getElementById('modalYear2').textContent = movie.year || 'N/A';
                }
                if (document.getElementById('modalDuration')) {
                    document.getElementById('modalDuration').textContent = movie.duration || 'N/A';
                    document.getElementById('modalDuration2').textContent = movie.duration || 'N/A';
                }
                if (document.getElementById('modalType')) {
                    document.getElementById('modalType').textContent = movie.type || 'Original';
                }
                if (document.getElementById('modalViews')) {
                    document.getElementById('modalViews').textContent = movie.views || '0';
                }
                
                // Update background if poster available
                updateModalBackground(movie);
            }
        })
        .catch(error => {
            console.error('Error updating modal header:', error);
        });
}

function updateModalBackground(movie) {
    const headerBg = document.getElementById('modalHeaderBg');
    const posterUrl = movie.poster_file_path ? 
        UPLOAD_BASE_URL + movie.poster_file_path : 
        (movie.poster_url || '');
    
    if (posterUrl) {
        headerBg.style.background = `linear-gradient(135deg, rgba(26,31,37,0.8) 0%, rgba(42,63,95,0.8) 100%), url('${posterUrl}') center/cover`;
    }
}

function loadRelatedMovies(currentMovieId) {
    fetch('ajax/get-related-movies.php?id=' + currentMovieId)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('relatedMoviesContainer');
            
            if (data.success && data.movies.length > 0) {
                let html = '';
                data.movies.forEach(movie => {
                    const posterUrl = movie.poster_file_path ? 
                        UPLOAD_BASE_URL + movie.poster_file_path : 
                        (movie.poster_url || 'assets/images/default-poster.jpg');
                    
                    html += `
                    <div class="related-movie-item" onclick="switchMovie(${movie.id})" data-movie-id="${movie.id}">
                        <img src="${posterUrl}" 
                             alt="${movie.title}" 
                             class="related-movie-poster"
                             onerror="this.src='assets/images/default-poster.jpg'">
                        <div class="related-movie-info">
                            <div class="related-movie-title">${movie.title}</div>
                            <div class="related-movie-meta">
                                <span>${movie.year || 'N/A'}</span>
                                <span>•</span>
                                <span>${movie.rating || 'N/A'}</span>
                            </div>
                        </div>
                    </div>`;
                });
                container.innerHTML = html;
                
                // Update related count
                document.getElementById('relatedCount').textContent = data.movies.length;
                
                // Set first movie as active
                const firstItem = container.querySelector('.related-movie-item');
                if (firstItem) {
                    firstItem.classList.add('active');
                }
            } else {
                container.innerHTML = `
                    <div class="text-center py-3">
                        <i class="fas fa-film text-muted mb-2"></i>
                        <p class="small text-muted mb-0">No related movies found</p>
                    </div>
                `;
                document.getElementById('relatedCount').textContent = '0';
            }
        })
        .catch(error => {
            console.error('Error loading related movies:', error);
            document.getElementById('relatedMoviesContainer').innerHTML = `
                <div class="text-center py-3">
                    <i class="fas fa-exclamation-triangle text-warning mb-2"></i>
                    <p class="small text-muted mb-0">Error loading related movies</p>
                </div>
            `;
        });
}

function switchMovie(movieId) {
    // Update active state in sidebar
    document.querySelectorAll('.related-movie-item').forEach(item => {
        item.classList.remove('active');
    });
    const activeItem = document.querySelector(`[data-movie-id="${movieId}"]`);
    if (activeItem) {
        activeItem.classList.add('active');
    }
    
    // Show loading in main content
    document.getElementById('movieInfoSection').innerHTML = `
        <div class="loading-state">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Loading movie details...</p>
        </div>
    `;
    
    // Load new movie details
    fetch('movie-details.php?id=' + movieId)
        .then(response => response.text())
        .then(html => {
            document.getElementById('movieInfoSection').innerHTML = html;
            updateModalHeader(movieId);
            updateVideoPlayer(movieId);
        })
        .catch(error => {
            console.error('Error switching movie:', error);
            showErrorState('Error loading movie. Please try again.');
        });
}

function updateVideoPlayer(movieId) {
    fetch('ajax/get-movie-data.php?id=' + movieId)
        .then(response => response.json())
        .then(data => {
            const videoPlayer = document.getElementById('mainVideoPlayer');
            const videoSource = document.getElementById('videoSource');
            const videoPlaceholder = document.getElementById('videoPlaceholder');
            
            if (data.success && data.movie.movie_file_path) {
                videoSource.src = UPLOAD_BASE_URL + data.movie.movie_file_path;
                videoPlayer.load();
                
                // Show video player, hide placeholder
                if (videoPlaceholder) videoPlaceholder.style.display = 'none';
                videoPlayer.style.display = 'block';
            } else {
                // Show placeholder if no video file
                if (videoPlaceholder) videoPlaceholder.style.display = 'flex';
                videoPlayer.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error loading video data:', error);
            const videoPlaceholder = document.getElementById('videoPlaceholder');
            const videoPlayer = document.getElementById('mainVideoPlayer');
            
            if (videoPlaceholder) videoPlaceholder.style.display = 'flex';
            videoPlayer.style.display = 'none';
        });
}

function showErrorState(message) {
    document.getElementById('movieInfoSection').innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
            <h6>Error Loading Content</h6>
            <p class="text-muted">${message}</p>
            <button class="btn btn-primary btn-sm" onclick="window.location.reload()">Try Again</button>
        </div>
    `;
}

// Initialize category sliders
function initCategorySliders() {
    const sliders = document.querySelectorAll('.category-movies .row');
    
    sliders.forEach(slider => {
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
    });
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('movieModal');
    if (event.target === modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('movieModal');
    if (modal && modal.style.display !== 'none') {
        if (event.key === 'Escape') {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
        }
    }
});

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects for movie cards
    const movieCards = document.querySelectorAll('.movie-card');
    
    movieCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Initialize category sliders
    initCategorySliders();
});
</script>