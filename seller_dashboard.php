<?php
/**
 * Seller Dashboard
 * Management console for registered users to manage their listings
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$userId = $_SESSION['user_id'];

// Fetch seller statistics
$stats = [
    'active' => $pdo->query("SELECT COUNT(*) FROM user_items WHERE seller_id = $userId AND status = 'active'")->fetchColumn(),
    'sold' => $pdo->query("SELECT COUNT(*) FROM user_items WHERE seller_id = $userId AND status = 'sold'")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM user_items WHERE seller_id = $userId AND status = 'pending'")->fetchColumn(),
    'total_earned' => $pdo->query("SELECT SUM(price) FROM user_items WHERE seller_id = $userId AND status = 'sold'")->fetchColumn() ?: 0
];

// Fetch items
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : 'active';
$validStatuses = ['active', 'sold', 'pending', 'hidden', 'orders'];
if (!in_array($statusFilter, $validStatuses)) {
    $statusFilter = 'active';
}

$items = [];
$incomingOrders = [];

if ($statusFilter == 'orders') {
    // Fetch orders for this seller
    $stmt = $pdo->prepare("SELECT o.*, u.full_name as buyer_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.seller_id = ? ORDER BY o.order_date DESC");
    $stmt->execute([$userId]);
    $incomingOrders = $stmt->fetchAll();
}
else {
    $stmt = $pdo->prepare("SELECT * FROM user_items WHERE seller_id = ? AND status = ? ORDER BY created_at DESC");
    $stmt->execute([$userId, $statusFilter]);
    $items = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
        <div>
            <h6 class="text-primary fw-bold text-uppercase smallest letter-spacing-2 mb-2">Management Console</h6>
            <h1 class="display-6 fw-bold mb-0">Seller Dashboard</h1>
        </div>
        <div>
            <a href="sell_item.php" class="btn btn-primary rounded-pill px-4 py-2 fw-600 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> List New Item
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary-subtle p-2 rounded-3 me-3">
                        <i class="bi bi-box-seam text-primary"></i>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase">Active</span>
                </div>
                <h3 class="fw-bold m-0"><?php echo $stats['active']; ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                        <i class="bi bi-cash-stack text-success"></i>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase">Sold</span>
                </div>
                <h3 class="fw-bold m-0"><?php echo $stats['sold']; ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-warning-subtle p-2 rounded-3 me-3">
                        <i class="bi bi-clock-history text-warning"></i>
                    </div>
                    <span class="small fw-bold text-muted text-uppercase">Pending</span>
                </div>
                <h3 class="fw-bold m-0"><?php echo $stats['pending']; ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-1 border-primary-subtle bg-primary bg-opacity-10 shadow-sm rounded-4 h-100 p-3 text-primary">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-white p-2 rounded-3 me-3">
                        <i class="bi bi-graph-up-arrow text-primary"></i>
                    </div>
                    <span class="small fw-bold text-uppercase">Total Earned</span>
                </div>
                <h3 class="fw-bold m-0"><?php echo formatPrice($stats['total_earned']); ?></h3>
            </div>
        </div>
    </div>

    <!-- Management Section -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom p-4">
            <ul class="nav nav-pills card-header-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'active' ? 'active' : 'text-muted'; ?>" href="?status=active">Active Listings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'sold' ? 'active' : 'text-muted'; ?>" href="?status=sold">Sold Items</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'pending' ? 'active' : 'text-muted'; ?>" href="?status=pending">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-4 <?php echo $statusFilter == 'orders' ? 'active' : 'text-muted'; ?>" href="?status=orders">Incoming Orders</a>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <?php if ($statusFilter == 'orders'): ?>
                <?php if (empty($incomingOrders)): ?>
                    <div class="text-center py-5 px-4">
                        <i class="bi bi-cart-x display-4 text-light mb-3 d-block"></i>
                        <h5 class="fw-bold">No incoming orders yet</h5>
                        <p class="text-muted small mb-0">Orders will appear here once buyers checkout your items.</p>
                    </div>
                <?php
    else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0 small text-uppercase fw-bold text-muted">Order ID</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted">Buyer</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Date</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Status</th>
                                    <th class="pe-4 py-3 border-0 small text-uppercase fw-bold text-muted text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($incomingOrders as $order): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <span class="fw-bold text-primary">#<?php echo $order['id']; ?></span>
                                        </td>
                                        <td class="py-3">
                                            <div class="fw-500"><?php echo htmlspecialchars($order['buyer_name']); ?></div>
                                            <div class="smallest text-muted text-uppercase"><?php echo htmlspecialchars($order['payment_method']); ?></div>
                                        </td>
                                        <td class="py-3 text-center small text-muted">
                                            <?php echo date('M d, Y', strtotime($order['order_date'])); ?>
                                        </td>
                                        <td class="py-3 text-center">
                                            <span class="badge <?php echo $order['status'] == 'paid' || $order['status'] == 'processing' ? 'bg-success' : 'bg-warning'; ?> rounded-pill px-3">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="view_order_details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php
        endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php
    endif; ?>
            <?php
elseif (empty($items)): ?>
                <div class="text-center py-5 px-4">
                    <i class="bi bi-inboxes display-4 text-light mb-3 d-block"></i>
                    <h5 class="fw-bold">No <?php echo $statusFilter; ?> items found</h5>
                    <p class="text-muted smaill mb-0">Start selling your collectibles today!</p>
                </div>
            <?php
else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 border-0 small text-uppercase fw-bold text-muted">Item</th>
                                <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Price</th>
                                <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Category</th>
                                <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Date Listed</th>
                                <th class="pe-4 py-3 border-0 small text-uppercase fw-bold text-muted text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo SITE_URL . '/' . htmlspecialchars($item['image_url']); ?>" class="rounded-3 me-3 object-fit-cover shadow-sm" style="width: 50px; height: 50px;" onerror="this.src='https://via.placeholder.com/50?text=NA'">
                                            <div>
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                <span class="smallest text-uppercase text-muted fw-bold"><?php echo htmlspecialchars($item['item_condition']); ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="fw-bold text-dark"><?php echo formatPrice($item['price']); ?></span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge border text-muted rounded-pill px-3 font-weight-500"><?php echo htmlspecialchars($item['category']); ?></span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="small text-muted"><?php echo date('M d, Y', strtotime($item['created_at'])); ?></span>
                                    </td>
                                    <td class="pe-4 py-3 text-end">
                                        <?php if ($item['status'] == 'active'): ?>
                                            <form action="edit_user_item.php" method="POST" class="d-inline" onsubmit="return confirm('Mark as sold? This cannot be undone.');">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="status" value="sold">
                                                <input type="hidden" name="name" value="<?php echo htmlspecialchars($item['name']); ?>">
                                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($item['category']); ?>">
                                                <input type="hidden" name="price" value="<?php echo $item['price']; ?>">
                                                <input type="hidden" name="condition" value="<?php echo htmlspecialchars($item['item_condition']); ?>">
                                                <input type="hidden" name="description" value="<?php echo htmlspecialchars($item['description']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success border rounded-pill me-1" title="Mark as Sold">
                                                    <i class="bi bi-check-lg"></i> Sold
                                                </button>
                                            </form>
                                            <a href="edit_user_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-light border rounded-pill me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="delete_user_item.php" method="POST" class="d-inline" onsubmit="return confirm('Archive this listing?');">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border rounded-pill" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php
        else: ?>
                                            <span class="badge <?php echo $item['status'] == 'sold' ? 'bg-success' : 'bg-warning'; ?> rounded-pill px-3">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        <?php
        endif; ?>
                                    </td>
                                </tr>
                            <?php
    endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
