<?php
/**
 * My Orders Page
 * Lists all orders placed by the user
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Ensure user is logged in
requireLogin();

$userId = $_SESSION['user_id'];

// Fetch all orders for the user
$stmt = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5 pb-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="bg-primary p-4 text-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-white display-4"></i>
                    </div>
                    <h5 class="text-white fw-bold mb-0"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                    <p class="text-white-50 small mb-0"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
                <div class="list-group list-group-flush">
                    <a href="account.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-person-gear me-2"></i> Account Settings
                    </a>
                    <a href="my_orders.php" class="list-group-item list-group-item-action active border-0 px-4 py-3">
                        <i class="bi bi-bag-check me-2"></i> My Order History
                    </a>
                    <a href="seller_dashboard.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-shop-window me-2"></i> Seller Console
                    </a>
                    <a href="cart.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-cart3 me-2"></i> My Cart
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Header -->
            <div class="mb-5 d-flex justify-content-between align-items-end">
                <div>
                    <h1 class="h3 fw-bold mb-1">My Order History</h1>
                    <p class="text-muted small">Track your purchases from the store and community marketplace</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium">
                        Total Orders: <?php echo count($orders); ?>
                    </span>
                </div>
            </div>

            <?php if (empty($orders)): ?>
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                    <div class="mb-4 d-inline-block p-4 rounded-circle bg-light opacity-50 mx-auto">
                        <i class="bi bi-bag-x display-1 text-muted"></i>
                    </div>
                    <h4 class="fw-bold">No orders found</h4>
                    <p class="text-muted mb-4">You haven't placed any orders yet. Start collecting today!</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="catalog.php" class="btn btn-primary rounded-pill px-4">Browse Store</a>
                        <a href="marketplace.php" class="btn btn-outline-primary rounded-pill px-4">Marketplace</a>
                    </div>
                </div>
            <?php
else: ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0 small text-uppercase fw-bold text-muted">Order ID</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Date</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Items</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Total</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Status</th>
                                    <th class="pe-4 py-3 border-0 small text-uppercase fw-bold text-muted text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="ps-4 py-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light p-2 rounded-3 me-3 text-primary">
                                                    <i class="bi <?php echo $order['order_type'] == 'store' ? 'bi-shop' : 'bi-people'; ?>"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold d-block">#<?php echo $order['id']; ?></span>
                                                    <span class="smallest text-muted text-uppercase fw-bold letter-spacing-1"><?php echo $order['order_type']; ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 text-center">
                                            <span class="small text-muted"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <span class="badge border text-muted rounded-pill px-3 font-weight-500"><?php echo $order['item_count']; ?></span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <span class="fw-bold text-dark"><?php echo formatPrice($order['total']); ?></span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <?php
        $statusBadge = 'bg-warning';
        if ($order['status'] == 'paid' || $order['status'] == 'processing')
            $statusBadge = 'bg-success';
        if ($order['status'] == 'shipped' || $order['status'] == 'delivered')
            $statusBadge = 'bg-info';
        if ($order['status'] == 'failed' || $order['status'] == 'cancelled')
            $statusBadge = 'bg-danger';
?>
                                            <span class="badge <?php echo $statusBadge; ?> rounded-pill px-3 fw-bold text-uppercase smallest">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 py-4 text-end">
                                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php
    endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
