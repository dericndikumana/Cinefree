<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    // Show admin banner if active
    $activeAd = getActiveAd();
    if ($activeAd): ?>
    <div class="admin-banner alert alert-info mb-0 text-center" style="background-color: <?php echo $activeAd['banner_color']; ?>">
        <div class="container">
            <span><?php echo htmlspecialchars($activeAd['content']); ?></span>
            <button type="button" class="btn-close float-end" id="closeBanner"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-film me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Content Type
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?type=original">Original Movies</a></li>
                            <li><a class="dropdown-item" href="?type=translated">Translated/Dubbed</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu" id="categoriesDropdown">
                            <?php
                            $categories = getCategories();
                            foreach ($categories as $category): ?>
                                <li><a class="dropdown-item" href="?category=<?php echo $category['slug']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <form method="GET" class="d-flex me-3">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search movies..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <button class="btn btn-outline-light me-2" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                    <?php if (isAdminLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/" class="btn btn-outline-warning me-2">
                            <i class="fas fa-user-cog me-2"></i>Admin Panel
                        </a>
                        <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/admin/login.php" class="btn btn-outline-warning">
                            <i class="fas fa-user-cog me-2"></i>Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div style="padding-top: 76px;"></div>