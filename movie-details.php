<?php
require_once 'includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('<div class="alert alert-danger">Movie ID is required</div>');
}

$movieId = intval($_GET['id']);
$movie = getMovieById($movieId);

if (!$movie) {
    die('<div class="alert alert-danger">Movie not found</div>');
}

// Get movie comments
$comments = getMovieComments($movieId);
$commentCount = count($comments);

// Update view count
incrementViewCount($movieId);
?>

<!-- Movie Details Content -->
<div class="movie-details-content">
    <!-- Basic Info Row -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="movie-detail-title" data-movie-title><?php echo htmlspecialchars($movie['title']); ?></h3>
            <p class="movie-description text-muted mb-3">
                <?php echo htmlspecialchars($movie['description'] ?? 'No description available.'); ?>
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="movie-actions">
                <span class="badge bg-primary fs-6"><?php echo $movie['rating'] ?? 'N/A'; ?>/10</span>
            </div>
        </div>
    </div>

    <!-- Movie Metadata -->
    <div class="movie-metadata-grid mb-4">
        <div class="metadata-item">
            <strong><i class="fas fa-calendar me-2"></i>Release Year:</strong>
            <span><?php echo $movie['year'] ?? 'N/A'; ?></span>
        </div>
        <div class="metadata-item">
            <strong><i class="fas fa-clock me-2"></i>Duration:</strong>
            <span><?php echo $movie['duration'] ?? 'N/A'; ?></span>
        </div>
        <div class="metadata-item">
            <strong><i class="fas fa-film me-2"></i>Type:</strong>
            <span><?php echo ucfirst($movie['type'] ?? 'Original'); ?></span>
        </div>
        <div class="metadata-item">
            <strong><i class="fas fa-globe me-2"></i>Language:</strong>
            <span><?php echo $movie['language'] ?? 'English'; ?></span>
        </div>
        <div class="metadata-item">
            <strong><i class="fas fa-eye me-2"></i>Views:</strong>
            <span><?php echo $movie['views'] ?? '0'; ?></span>
        </div>
        <div class="metadata-item">
            <strong><i class="fas fa-tags me-2"></i>Category:</strong>
            <span><?php echo htmlspecialchars($movie['category_name'] ?? 'Uncategorized'); ?></span>
        </div>
    </div>

    <!-- Movie Storyline -->
    <div class="movie-storyline card-modern mb-4">
        <h5 class="section-title-sm mb-3">
            <i class="fas fa-book-open me-2"></i>Storyline
        </h5>
        <p class="storyline-text">
            <?php echo nl2br(htmlspecialchars($movie['storyline'] ?? $movie['description'] ?? 'No storyline available.')); ?>
        </p>
    </div>

    <!-- Movie Details Grid -->
    <div class="row">
        <div class="col-md-6">
            <div class="details-section card-modern mb-4">
                <h5 class="section-title-sm mb-3">
                    <i class="fas fa-info-circle me-2"></i>Details
                </h5>
                <div class="details-list">
                    <?php if (!empty($movie['director'])): ?>
                    <div class="detail-item">
                        <strong>Director:</strong>
                        <span><?php echo htmlspecialchars($movie['director']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($movie['cast'])): ?>
                    <div class="detail-item">
                        <strong>Cast:</strong>
                        <span><?php echo htmlspecialchars($movie['cast']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($movie['genre'])): ?>
                    <div class="detail-item">
                        <strong>Genre:</strong>
                        <span><?php echo htmlspecialchars($movie['genre']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="detail-item">
                        <strong>Quality:</strong>
                        <span class="badge bg-success"><?php echo $movie['quality'] ?? 'HD'; ?></span>
                    </div>
                    
                    <?php if (!empty($movie['file_size'])): ?>
                    <div class="detail-item">
                        <strong>File Size:</strong>
                        <span><?php echo htmlspecialchars($movie['file_size']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="download-section card-modern mb-4">
                <h5 class="section-title-sm mb-3">
                    <i class="fas fa-download me-2"></i>Download
                </h5>
                <?php if (!empty($movie['movie_file_path'])): ?>
                    <a href="<?php echo UPLOAD_BASE_URL . $movie['movie_file_path']; ?>" 
                       class="btn btn-success w-100 mb-2" download>
                        <i class="fas fa-download me-2"></i>Download Movie
                    </a>
                    <small class="text-muted">File will be downloaded directly</small>
                <?php else: ?>
                    <p class="text-muted mb-2">Download not available</p>
                    <small class="text-muted">Streaming only</small>
                <?php endif; ?>
            </div>
            
            <!-- Share Section -->
            <div class="share-section card-modern">
                <h5 class="section-title-sm mb-3">
                    <i class="fas fa-share-alt me-2"></i>Share
                </h5>
                <div class="share-buttons">
                    <?php
                    $shareUrl = urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
                    $shareTitle = urlencode($movie['title']);
                    ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $shareUrl; ?>" 
                       target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo $shareUrl; ?>&text=<?php echo $shareTitle; ?>" 
                       target="_blank" class="btn btn-outline-info btn-sm me-2 mb-2">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://wa.me/?text=<?php echo $shareTitle . ' ' . $shareUrl; ?>" 
                       target="_blank" class="btn btn-outline-success btn-sm me-2 mb-2">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <button onclick="copyToClipboard('<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>')" 
                            class="btn btn-outline-secondary btn-sm me-2 mb-2">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comments-section card-modern mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="section-title-sm mb-0">
                <i class="fas fa-comments me-2"></i>Comments
                <span class="badge bg-primary ms-2"><?php echo $commentCount; ?></span>
            </h5>
        </div>

        <!-- Comment Form -->
        <div class="comment-form mb-4">
            <form id="commentForm" method="POST" action="ajax/add-comment.php">
                <input type="hidden" name="movie_id" value="<?php echo $movieId; ?>">
                <div class="mb-3">
                    <label for="commentAuthor" class="form-label text-light">Your Name</label>
                    <input type="text" class="form-control form-control-sm" id="commentAuthor" name="author" 
                           placeholder="Enter your name" required>
                </div>
                <div class="mb-3">
                    <label for="commentText" class="form-label text-light">Your Comment</label>
                    <textarea class="form-control form-control-sm" id="commentText" name="comment" 
                              rows="3" placeholder="Share your thoughts about this movie..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-paper-plane me-2"></i>Post Comment
                </button>
            </form>
        </div>

        <!-- Comments List -->
        <div class="comments-list" id="commentsList">
            <?php if (empty($comments)): ?>
                <div class="no-comments text-center py-4">
                    <i class="fas fa-comment-slash fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No comments yet. Be the first to comment!</p>
                </div>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item mb-3 pb-3 border-bottom border-secondary">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="comment-author">
                                <strong class="text-primary"><?php echo htmlspecialchars($comment['author']); ?></strong>
                            </div>
                            <small class="text-muted">
                                <?php echo date('M j, Y \a\t g:i A', strtotime($comment['created_at'])); ?>
                            </small>
                        </div>
                        <div class="comment-text">
                            <p class="mb-0 text-light"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Movie Details Specific Styles */
.movie-detail-title {
    color: #ffffff;
    font-weight: 700;
    margin-bottom: 10px;
}

.movie-description {
    font-size: 1rem;
    line-height: 1.6;
}

.movie-metadata-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    padding: 20px;
    background: rgba(30, 35, 40, 0.6);
    border-radius: 12px;
    border: 1px solid #2a2f35;
}

.metadata-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.metadata-item:last-child {
    border-bottom: none;
}

.metadata-item strong {
    color: #a0a0a0;
    font-size: 0.9rem;
}

.metadata-item span {
    color: #ffffff;
    font-weight: 500;
}

.movie-storyline {
    background: rgba(30, 35, 40, 0.6);
}

.storyline-text {
    color: #e5e5e5;
    line-height: 1.7;
    margin: 0;
}

.details-section, .download-section, .share-section {
    background: rgba(30, 35, 40, 0.6);
    height: 100%;
}

.details-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-item strong {
    color: #a0a0a0;
    font-size: 0.9rem;
}

.detail-item span {
    color: #ffffff;
    text-align: right;
}

.share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.share-buttons .btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

/* Comments Section Styles */
.comments-section {
    background: rgba(30, 35, 40, 0.6);
}

.comment-form {
    padding: 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
    border: 1px solid #2a2f35;
}

.comment-form .form-label {
    font-size: 0.9rem;
    font-weight: 500;
}

.comment-form .form-control {
    background: rgba(255,255,255,0.1);
    border: 1px solid #2a2f35;
    color: #ffffff;
}

.comment-form .form-control:focus {
    background: rgba(255,255,255,0.15);
    border-color: #3a5f8a;
    color: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(58, 95, 138, 0.25);
}

.comment-form .form-control::placeholder {
    color: #a0a0a0;
}

.comments-list {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 10px;
}

.comments-list::-webkit-scrollbar {
    width: 4px;
}

.comments-list::-webkit-scrollbar-track {
    background: #1a1f25;
    border-radius: 2px;
}

.comments-list::-webkit-scrollbar-thumb {
    background: #3a5f8a;
    border-radius: 2px;
}

.comment-item {
    padding: 15px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
    margin-bottom: 10px;
    border: 1px solid rgba(255,255,255,0.1);
}

.comment-author {
    font-weight: 600;
}

.comment-text p {
    line-height: 1.5;
    margin: 0;
}

.no-comments {
    padding: 40px 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .movie-metadata-grid {
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 15px;
    }
    
    .metadata-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .detail-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .detail-item span {
        text-align: left;
    }
    
    .share-buttons {
        justify-content: center;
    }
}

/* Animation for new comments */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.comment-item.new-comment {
    animation: fadeIn 0.5s ease-in-out;
}
</style>

<script>
// Comment form handling
document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('commentForm');
    
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Posting...';
            submitBtn.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add new comment to the list
                    addNewComment(data.comment);
                    
                    // Reset form
                    this.reset();
                    
                    // Update comment count
                    updateCommentCount();
                    
                    // Show success message
                    showAlert('Comment posted successfully!', 'success');
                } else {
                    showAlert(data.message || 'Error posting comment', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error posting comment. Please try again.', 'error');
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});

function addNewComment(comment) {
    const commentsList = document.getElementById('commentsList');
    const noComments = commentsList.querySelector('.no-comments');
    
    // Remove "no comments" message if it exists
    if (noComments) {
        noComments.remove();
    }
    
    // Create new comment element
    const commentElement = document.createElement('div');
    commentElement.className = 'comment-item mb-3 pb-3 border-bottom border-secondary new-comment';
    commentElement.innerHTML = `
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="comment-author">
                <strong class="text-primary">${comment.author}</strong>
            </div>
            <small class="text-muted">
                ${new Date(comment.created_at).toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric', 
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true 
                })}
            </small>
        </div>
        <div class="comment-text">
            <p class="mb-0 text-light">${comment.comment.replace(/\n/g, '<br>')}</p>
        </div>
    `;
    
    // Add to the top of comments list
    commentsList.insertBefore(commentElement, commentsList.firstChild);
    
    // Remove animation class after animation completes
    setTimeout(() => {
        commentElement.classList.remove('new-comment');
    }, 500);
}

function updateCommentCount() {
    const commentCountBadge = document.querySelector('.comments-section .badge');
    if (commentCountBadge) {
        const currentCount = parseInt(commentCountBadge.textContent);
        commentCountBadge.textContent = currentCount + 1;
    }
}

function showAlert(message, type) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    `;
    
    // Add to the top of the comments section
    const commentsSection = document.querySelector('.comments-section');
    commentsSection.insertBefore(alertDiv, commentsSection.firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showAlert('Link copied to clipboard!', 'success');
    }, function(err) {
        console.error('Could not copy text: ', err);
        showAlert('Failed to copy link', 'error');
    });
}
</script>