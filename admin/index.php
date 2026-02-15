<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Fetch Quick Stats
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total) FROM orders WHERE status = 'paid' OR status = 'processing'")->fetchColumn() ?: 0;
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Fetch Products for Inventory Management
$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll();

// Fetch Recent Orders (Limited)
$stmt = $pdo->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 5");
$stmt->execute();
$recentOrders = $stmt->fetchAll();

$pageTitle = 'Dashboard';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Overview</h6>
                    <h1 class="h2 fw-bold mb-0">Dashboard</h1>
                </div>
                <div>
                    <a href="add_product.php" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i> Add Product
                    </a>
                </div>
            </header>

            <!-- Stats Row -->
            <div class="row g-4 mb-5">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-primary-subtle p-2 rounded-3 me-3">
                                <i class="bi bi-currency-dollar text-primary"></i>
                            </div>
                            <span class="detail-label mb-0">Revenue</span>
                        </div>
                        <h3 class="fw-bold mb-0"><?php echo formatPrice($totalRevenue); ?></h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-warning-subtle p-2 rounded-3 me-3">
                                <i class="bi bi-clock-history text-warning"></i>
                            </div>
                            <span class="detail-label mb-0">Pending</span>
                        </div>
                        <h3 class="fw-bold mb-0"><?php echo $pendingOrders; ?></h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-success-subtle p-2 rounded-3 me-3">
                                <i class="bi bi-receipt text-success"></i>
                            </div>
                            <span class="detail-label mb-0">Orders</span>
                        </div>
                        <h3 class="fw-bold mb-0"><?php echo $totalOrders; ?></h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-info-subtle p-2 rounded-3 me-3">
                                <i class="bi bi-box-seam text-info"></i>
                            </div>
                            <span class="detail-label mb-0">Products</span>
                        </div>
                        <h3 class="fw-bold mb-0"><?php echo $totalProducts; ?></h3>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Product Inventory -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Product Inventory</h5>
                             <span class="badge bg-light text-dark border"><?php echo count($products); ?> Items</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3 border-0 detail-label">Item</th>
                                        <th class="py-3 border-0 detail-label">Category</th>
                                        <th class="py-3 border-0 detail-label">Price</th>
                                        <th class="py-3 border-0 detail-label text-center">Stock</th>
                                        <th class="pe-4 py-3 border-0 detail-label text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" class="rounded-3 me-3 object-fit-cover border" width="40" height="40" onerror="this.src='https://via.placeholder.com/40'">
                                                <div class="fw-500 text-dark"><?php echo htmlspecialchars($product['name']); ?></div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-muted small"><?php echo htmlspecialchars($product['category']); ?></td>
                                        <td class="py-3 fw-bold"><?php echo formatPrice($product['price']); ?></td>
                                        <td class="py-3 text-center">
                                            <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?> rounded-pill px-3">
                                                <?php echo $product['stock']; ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-light border rounded-pill me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="delete_product.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border rounded-pill" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
