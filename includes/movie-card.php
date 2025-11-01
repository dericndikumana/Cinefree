<?php
// This file is included in the loop where $movie is available
?>
<div class="movie-card" onclick="showMovieDetails(<?php echo $movie['id']; ?>)">
    <div class="movie-poster-container">
        <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" 
             alt="<?php echo htmlspecialchars($movie['title']); ?>" 
             class="movie-poster"
             onerror="this.src='https://via.placeholder.com/300x450/333333/FFFFFF?text=No+Image' ">
        <div class="movie-overlay">
            <div class="movie-actions">
                <?php if (!empty($movie['movie_file_path'])): ?>
                    <span class="badge bg-success mb-1">
                        <i class="fas fa-download me-1"></i>Available
                    </span>
                <?php endif; ?>
                <button class="btn btn-sm btn-primary">
                    <i class="fas fa-eye me-1"></i>View Details
                </button>
            </div>
        </div>
        <div class="movie-badge-top">
            <span class="badge bg-primary"><?php echo $movie['rating']; ?></span>
        </div>
    </div>
    <div class="movie-info">
        <h6 class="movie-title" title="<?php echo htmlspecialchars($movie['title']); ?>">
            <?php echo htmlspecialchars($movie['title']); ?>
        </h6>
        <div class="movie-meta">
            <span class="movie-year"><?php echo $movie['year']; ?></span>
            <span class="movie-duration"><?php echo $movie['duration']; ?></span>
        </div>
        <div class="movie-type">
            <span class="badge bg-secondary"><?php echo ucfirst($movie['content_type']); ?></span>
        </div>
    </div>
</div>