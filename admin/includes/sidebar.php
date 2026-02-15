<?php
/**
 * Admin Shared Sidebar
 */
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="sidebar-brand">
            <i class="bi bi-hexagon-fill text-primary"></i>
            <span>CONSOLE <small class="opacity-50 fw-light">v2.0</small></span>
        </a>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="sidebar-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="orders.php" class="sidebar-link <?php echo $currentPage == 'orders.php' ? 'active' : ''; ?>">
            <i class="bi bi-receipt"></i>
            <span>Order History</span>
        </a>
        <hr class="mx-3 opacity-10">
        <a href="<?php echo SITE_URL; ?>" class="sidebar-link">
            <i class="bi bi-eye"></i>
            <span>Live Site</span>
        </a>
        <a href="<?php echo SITE_URL; ?>/logout.php" class="sidebar-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Sign Out</span>
        </a>
    </nav>
</aside>
