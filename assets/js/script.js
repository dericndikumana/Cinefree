// Movie loading functionality
function loadMovie(movieId) {
    // Show loading state
    const card = document.querySelector(`[data-movie-id="${movieId}"]`);
    if (card) {
        card.classList.add('loading');
        card.style.opacity = '0.7';
    }
    
    // Load movie data via AJAX
    fetch(`ajax/get-movie-data.php?id=${movieId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the main player with new movie data
                updateMoviePlayer(data.movie);
                
                // Update sidebar active state
                updateSidebarActiveState(movieId);
                
                // Update URL without reloading
                history.pushState(null, null, `?id=${movieId}`);
            } else {
                alert('Error loading movie: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error loading movie:', error);
            alert('Error loading movie. Please try again.');
        })
        .finally(() => {
            if (card) {
                card.classList.remove('loading');
                card.style.opacity = '1';
            }
        });
}

function updateMoviePlayer(movie) {
    // Update video source
    const videoPlayer = document.getElementById('main-video-player');
    if (videoPlayer) {
        const videoSource = document.getElementById('video-source');
        if (videoSource && movie.movie_file_path) {
            videoSource.src = UPLOAD_BASE_URL + movie.movie_file_path;
            videoPlayer.load();
        }
    }
    
    // Update movie info
    if (document.getElementById('movie-title')) {
        document.getElementById('movie-title').textContent = movie.title;
    }
    if (document.getElementById('movie-description')) {
        document.getElementById('movie-description').textContent = movie.description;
    }
    
    // Update poster if exists
    const poster = document.getElementById('movie-poster');
    if (poster) {
        poster.src = movie.poster_file_path ? 
            UPLOAD_BASE_URL + movie.poster_file_path : 
            (movie.poster_url || 'assets/images/default-poster.jpg');
    }
}

function updateSidebarActiveState(activeMovieId) {
    // Remove active class from all cards
    document.querySelectorAll('.movie-card-sidebar').forEach(card => {
        card.classList.remove('active');
    });
    
    // Add active class to current movie card
    const activeCard = document.querySelector(`[data-movie-id="${activeMovieId}"]`);
    if (activeCard) {
        activeCard.classList.add('active');
    }
}