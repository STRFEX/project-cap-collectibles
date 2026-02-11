<?php
/**
 * Admin Dashboard
 * Display statistics and product management
 */
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Get statistics
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn() ?? 0;
$totalCategories = $pdo->query("SELECT COUNT(DISTINCT category) FROM products")->fetchColumn();

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Console | CollectiblesShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon.ico">
    <link rel="icon" type="image/svg+xml" href="../assets/img/favicon.svg">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="sidebar-brand">
                    <i class="bi bi-gear-fill text-primary"></i>
                    <span>CONSOLE <small class="opacity-50 fw-light">v2.0</small></span>
                </a>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="sidebar-link active">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link">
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

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Nav / Header Area -->
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Overview</h6>
                    <h1 class="h2 fw-bold mb-0">Marketplace Stats</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-md-block pe-3 border-end">
                        <div class="fw-bold small"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                        <div class="text-muted smallest">Administrator</div>
                    </div>
                    <a href="add_product.php" class="btn btn-primary d-flex align-items-center shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i> Register Item
                    </a>
                </div>
            </header>

            <!-- Stats Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-archive-fill"></i>
                        </div>
                        <div class="text-muted small fw-bold text-uppercase mb-1">Products</div>
                        <div class="h3 fw-bold mb-0"><?php echo $totalProducts; ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div class="text-muted small fw-bold text-uppercase mb-1">Total Sales</div>
                        <div class="h3 fw-bold mb-0"><?php echo $totalOrders; ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-piggy-bank-fill"></i>
                        </div>
                        <div class="text-muted small fw-bold text-uppercase mb-1">Revenue</div>
                        <div class="h3 fw-bold mb-0"><?php echo formatPrice($totalRevenue); ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-grid-fill"></i>
                        </div>
                        <div class="text-muted small fw-bold text-uppercase mb-1">Categories</div>
                        <div class="h3 fw-bold mb-0"><?php echo $totalCategories; ?></div>
                    </div>
                </div>
            </div>

            <!-- Inventory Table -->
            <div class="mgmt-card">
                <div class="mgmt-header">
                    <h5 class="fw-bold mb-0">Inventory Registry</h5>
                    <div class="input-group w-auto">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search small"></i></span>
                        <input type="text" class="form-control form-control-sm bg-light border-0 px-3" placeholder="Filter inventory..." style="width: 250px;">
                    </div>
                </div>
                <div class="p-0">
                    <?php if (count($products) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Product Details</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" 
                                                         class="product-thumb me-3" 
                                                         onerror="this.src='https://via.placeholder.com/80x80?text=?'">
                                                    <div>
                                                        <div class="fw-bold text-dark small"><?php echo htmlspecialchars($product['name']); ?></div>
                                                        <div class="text-muted smallest">ID: #<?php echo $product['id']; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border fw-normal px-3 py-2 rounded-pill"><?php echo htmlspecialchars($product['category']); ?></span>
                                            </td>
                                            <td class="fw-bold"><?php echo formatPrice($product['price']); ?></td>
                                            <td>
                                                <?php if ($product['stock'] <= 5): ?>
                                                    <span class="status-badge status-danger">
                                                        Low Stock: <?php echo $product['stock']; ?>
                                                    </span>
                                                <?php
        else: ?>
                                                    <span class="status-badge status-success">
                                                        In Stock: <?php echo $product['stock']; ?>
                                                    </span>
                                                <?php
        endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" 
                                                       class="btn btn-sm btn-light" target="_blank" title="View">
                                                        <i class="bi bi-box-arrow-up-right"></i>
                                                    </a>
                                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="delete_product.php" method="POST" class="d-inline" onsubmit="return confirm('Archive record?');">
                                                        <?php echo csrfField(); ?>
                                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-box-seam display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold">No items found</h5>
                            <p class="text-muted small mb-4">Your product registry is currently empty.</p>
                            <a href="add_product.php" class="btn btn-primary rounded-pill px-4">Add Your First Product</a>
                        </div>
                    <?php
endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

