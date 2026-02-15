<?php
/**
 * Header Component
 * Navigation bar displayed on all pages
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

$currentPage = basename($_SERVER['PHP_SELF']);

// Initialize CSRF token
generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collectibles Shop - Premium Trading Cards, Stamps, Coins &amp; Vintage Toys</title>
    <meta name="description" content="Shop rare and authentic collectibles including Pokemon cards, stamps, coins, and vintage toys. Secure checkout and authentication guaranteed.">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico?v=1.1">
    <link rel="icon" type="image/svg+xml" href="<?php echo SITE_URL; ?>/assets/images/favicon.svg?v=1.1">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <i class="bi bi-hexagon-fill"></i> 
                <span>Collectibles<span class="text-accent">Shop</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="bi bi-list fs-3"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'catalog.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/catalog.php">Catalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'marketplace.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/marketplace.php">Marketplace</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link cart-link position-relative d-flex align-items-center" href="<?php echo SITE_URL; ?>/cart.php">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="d-lg-none ms-2">Cart</span>
                            <?php if (getCartCount() > 0): ?>
                                <span class="position-absolute badge rounded-circle cart-badge">
                                    <?php echo getCartCount(); ?>
                                </span>
                            <?php
endif; ?>
                        </a>
                    </li>
                    <li class="nav-item mx-lg-1 d-none d-lg-block text-border">
                        |
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person fs-5 me-2"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Account'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2 rounded-4">
                                <li><a class="dropdown-item rounded-3 py-2" href="<?php echo SITE_URL; ?>/account.php"><i class="bi bi-person-gear me-2"></i> My Account</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?php echo SITE_URL; ?>/my_orders.php"><i class="bi bi-bag-check me-2"></i> My Orders</a></li>
                                <li><a class="dropdown-item rounded-3 py-2" href="<?php echo SITE_URL; ?>/seller_dashboard.php"><i class="bi bi-shop-window me-2"></i> Seller Console</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider opacity-50"></li>
                                    <li><a class="dropdown-item rounded-3 py-2 text-primary fw-bold" href="<?php echo SITE_URL; ?>/admin/index.php"><i class="bi bi-speedometer2 me-2"></i> Admin Panel</a></li>
                                <?php
    endif; ?>
                                <li><hr class="dropdown-divider opacity-50"></li>
                                <li><a class="dropdown-item rounded-3 py-2 text-danger" href="<?php echo SITE_URL; ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php
else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-primary btn-sm px-4" href="<?php echo SITE_URL; ?>/register.php">Sign Up</a>
                        </li>
                    <?php
endif; ?>
                </ul>
            </div>
        </div>
    </nav>
