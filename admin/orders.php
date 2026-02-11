<?php
/**
 * Transaction Registry | Management Console
 * Displays all customer orders for administrative review
 */
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Fetch all orders with customer details
$stmt = $pdo->query("
    SELECT o.*, u.full_name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Registry | Management Console</title>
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
            <!-- Top Nav / Header Area -->
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Transactions</h6>
                    <h1 class="h2 fw-bold mb-0">Order Registry</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-md-block pe-3 border-end">
                        <div class="fw-bold small"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                        <div class="text-muted smallest">Administrator</div>
                    </div>
                    <button class="btn btn-white border shadow-sm fw-bold">
                        <i class="bi bi-download me-2"></i> Export Report
                    </button>
                </div>
            </header>

            <!-- Order Table -->
            <div class="mgmt-card">
                <div class="mgmt-header">
                    <h5 class="fw-bold mb-0">Complete Ledger</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm bg-light border-0 px-3 rounded-pill" style="width: 150px;">
                            <option>All Status</option>
                            <option>Pending</option>
                            <option>Verified</option>
                            <option>Shipped</option>
                        </select>
                    </div>
                </div>
                <div class="p-0">
                    <?php if (count($orders) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Ref ID</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><span class="fw-bold text-primary">#<?php echo $order['id']; ?></span></td>
                                            <td>
                                                <div class="fw-bold text-dark small"><?php echo htmlspecialchars($order['full_name']); ?></div>
                                                <div class="text-muted smallest"><?php echo htmlspecialchars($order['email']); ?></div>
                                            </td>
                                            <td>
                                                <div class="small fw-500"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></div>
                                                <div class="smallest text-muted"><?php echo date('h:i A', strtotime($order['order_date'])); ?></div>
                                            </td>
                                            <td class="fw-bold text-dark"><?php echo formatPrice($order['total']); ?></td>
                                            <td>
                                                <span class="badge bg-light text-dark border fw-normal px-2 py-1 rounded-pill smallest">
                                                    <i class="bi bi-credit-card-2-front me-1"></i> <?php echo strtoupper($order['payment_method']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
        $status = strtolower($order['status']);
        $statusClass = 'status-info';
        if ($status == 'paid' || $status == 'completed' || $status == 'delivered')
            $statusClass = 'status-success';
        elseif ($status == 'failed' || $status == 'cancelled')
            $statusClass = 'status-danger';
        elseif ($status == 'pending')
            $statusClass = 'status-pending';
?>
                                                <span class="status-badge <?php echo $statusClass; ?>">
                                                    <?php echo $order['status']; ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="verify_payment.php?order_id=<?php echo $order['id']; ?>" 
                                                   class="btn btn-sm btn-dark px-3 fw-bold">
                                                    Review <i class="bi bi-chevron-right ms-1 small"></i>
                                                </a>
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
                            <i class="bi bi-receipt display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold">No transactions found</h5>
                            <p class="text-muted small">The order registry is currently empty.</p>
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

