<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Pagination Setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filters
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : 'all';
$typeFilter = isset($_GET['type']) ? sanitize($_GET['type']) : 'all';

// Build Query
$sql = "SELECT o.*, u.full_name as buyer_name, u.email as buyer_email, 
               s.full_name as seller_name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        LEFT JOIN users s ON o.seller_id = s.id";

$whereClauses = [];
$params = [];

if ($statusFilter != 'all') {
    $whereClauses[] = "o.status = ?";
    $params[] = $statusFilter;
}

if ($typeFilter != 'all') {
    $whereClauses[] = "o.order_type = ?";
    $params[] = $typeFilter;
}

if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

// Count Total for Pagination
$countSql = "SELECT COUNT(*) FROM orders o";
if (!empty($whereClauses)) {
    $countSql .= " WHERE " . implode(" AND ", $whereClauses);
}
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalOrders = $stmt->fetchColumn();
$totalPages = ceil($totalOrders / $limit);

// Fetch Data with Limit
$sql .= " ORDER BY o.order_date DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Order History';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | Collectibles Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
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
                <a href="index.php" class="sidebar-link">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link active">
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
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Transactions</h6>
                    <h1 class="h2 fw-bold mb-0">Order History</h1>
                </div>
            </header>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-center">
                        <ul class="nav nav-pills card-header-pills gap-2">
                            <li class="nav-item">
                                <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'all' ? 'active' : 'text-muted'; ?>" href="?status=all&type=<?php echo $typeFilter; ?>">All</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'pending' ? 'active' : 'text-muted'; ?>" href="?status=pending&type=<?php echo $typeFilter; ?>">Pending</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'paid' ? 'active' : 'text-muted'; ?>" href="?status=paid&type=<?php echo $typeFilter; ?>">Paid</a>
                            </li>
                        </ul>
                        
                        <div class="d-flex gap-2">
                            <select class="form-select rounded-pill" onchange="location.href='?status=<?php echo $statusFilter; ?>&type='+this.value">
                                <option value="all" <?php echo $typeFilter == 'all' ? 'selected' : ''; ?>>All Types</option>
                                <option value="store" <?php echo $typeFilter == 'store' ? 'selected' : ''; ?>>Store Orders</option>
                                <option value="marketplace" <?php echo $typeFilter == 'marketplace' ? 'selected' : ''; ?>>Marketplace</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 border-0 detail-label">Order ID</th>
                                <th class="py-3 border-0 detail-label">Customer</th>
                                <th class="py-3 border-0 detail-label">Type</th>
                                <th class="py-3 border-0 detail-label">Date</th>
                                <th class="py-3 border-0 detail-label">Total</th>
                                <th class="py-3 border-0 detail-label text-center">Status</th>
                                <th class="pe-4 py-3 border-0 detail-label text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <span class="fw-bold text-primary">#<?php echo $order['id']; ?></span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($order['buyer_name']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($order['buyer_email']); ?></div>
                                </td>
                                <td class="py-3">
                                    <?php if ($order['order_type'] == 'marketplace'): ?>
                                        <span class="badge bg-purple-soft text-purple border border-purple border-opacity-25 rounded-pill px-3">
                                            <i class="bi bi-shop me-1"></i> Marketplace
                                        </span>
                                        <div class="creative-text tiny mt-1 text-muted">Seller: <?php echo htmlspecialchars($order['seller_name']); ?></div>
                                    <?php else: ?>
                                        <span class="badge bg-blue-soft text-blue border border-blue border-opacity-25 rounded-pill px-3">
                                            <i class="bi bi-bag-fill me-1"></i> Store
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 text-muted small">
                                    <?php echo date('M d, Y', strtotime($order['order_date'])); ?>
                                    <div class="tiny text-muted opacity-75"><?php echo date('h:i A', strtotime($order['order_date'])); ?></div>
                                </td>
                                <td class="py-3 fw-bold">
                                    <?php echo formatPrice($order['total']); ?>
                                </td>
                                <td class="py-3 text-center">
                                    <span class="badge rounded-pill px-3 
                                        <?php 
                                            echo match($order['status']) {
                                                'paid', 'shipped', 'completed' => 'bg-success-subtle text-success',
                                                'pending', 'processing' => 'bg-warning-subtle text-warning',
                                                'cancelled', 'failed' => 'bg-danger-subtle text-danger',
                                                default => 'bg-secondary-subtle text-secondary'
                                            };
                                        ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No orders found matching your filters.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="card-footer bg-white border-top p-4">
                    <nav>
                        <ul class="pagination justify-content-center mb-0">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-start-pill" href="?page=<?php echo $page - 1; ?>&status=<?php echo $statusFilter; ?>&type=<?php echo $typeFilter; ?>">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $statusFilter; ?>&type=<?php echo $typeFilter; ?>"><?php echo $i; ?></a>
                            </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-end-pill" href="?page=<?php echo $page + 1; ?>&status=<?php echo $statusFilter; ?>&type=<?php echo $typeFilter; ?>">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .bg-purple-soft { background-color: rgba(111, 66, 193, 0.1); color: #6f42c1; }
        .bg-blue-soft { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .tiny { font-size: 0.75rem; }
    </style>
</body>
</html>
