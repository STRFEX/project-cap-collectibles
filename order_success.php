<?php
/**
 * Order Success Page
 * Display order confirmation and details
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

// Get order ID and multi flag
$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$multi = isset($_GET['multi']) ? (bool)$_GET['multi'] : false;

if ($orderId <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

// Fetch order items (handle both store and marketplace)
$stmt = $pdo->prepare("
    SELECT oi.*, 
           COALESCE(p.name, ui.name) as item_name, 
           COALESCE(p.image_url, ui.image_url) as item_image,
           COALESCE(p.category, ui.category) as item_category
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id AND oi.item_type = 'store'
    LEFT JOIN user_items ui ON oi.user_item_id = ui.id AND oi.item_type = 'marketplace'
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5 pb-5">
    <div class="text-center mb-5">
        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
            <i class="bi bi-check-lg display-3"></i>
        </div>
        <h1 class="fw-bold mb-2"><?php echo $multi ? 'Orders Confirmed!' : 'Order Confirmed!'; ?></h1>
        <p class="text-muted lead mb-0"><?php echo $multi ? 'Multiple orders have been created to handle different sellers.' : 'Your premium collectibles are secured and ready for shipment.'; ?></p>
        <div class="mt-4">
            <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">Reference: #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?><?php echo $multi ? ' (and others)' : ''; ?></span>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <!-- Order Details Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i> Transaction Summary</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Status</label>
                            <div><span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill small">PENDING VERIFICATION</span></div>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Method</label>
                            <div class="fw-bold text-dark"><?php echo strtoupper($order['payment_method']); ?></div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Total Paid</label>
                            <div class="h4 fw-bold text-primary mb-0"><?php echo formatPrice($order['total']); ?></div>
                        </div>
                    </div>

                    <div class="bg-light rounded-4 p-4">
                        <h6 class="fw-bold mb-3 small text-uppercase text-muted">Shipping Logistics</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($order['shipping_name']); ?></div>
                                <div class="small text-muted mb-2">Primary Recipient</div>
                                <div class="small text-dark">
                                    <?php echo htmlspecialchars($order['shipping_address']); ?><br>
                                    <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-muted mb-1">Contact Details</div>
                                <div class="small text-dark fw-bold"><i class="bi bi-telephone me-2"></i> <?php echo htmlspecialchars($order['shipping_phone']); ?></div>
                                <div class="small text-dark mt-2"><i class="bi bi-calendar-event me-2"></i> Placed on <?php echo date('M d, Y', strtotime($order['order_date'])); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Items Secured</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?php echo count($orderItems); ?> Unit(s)</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="small text-muted text-uppercase">
                                    <th class="ps-4 border-0 py-3">Catalog Item</th>
                                    <th class="border-0 py-3">Price</th>
                                    <th class="border-0 py-3">Qty</th>
                                    <th class="text-end pe-4 border-0 py-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-3 border overflow-hidden me-3" style="width: 50px; height: 50px;">
                                                    <img src="<?php echo htmlspecialchars($item['item_image']); ?>" 
                                                         alt="Item" class="w-100 h-100 object-fit-cover"
                                                         onerror="this.src='https://via.placeholder.com/50x50?text=Item'">
                                                </div>
                                                <div>
                                                    <div class="fw-bold small text-dark"><?php echo htmlspecialchars($item['item_name']); ?></div>
                                                    <div class="text-muted smallest"><?php echo htmlspecialchars($item['item_category']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small text-muted"><?php echo formatPrice($item['price']); ?></td>
                                        <td class="small fw-bold">×<?php echo $item['quantity']; ?></td>
                                        <td class="text-end pe-4 fw-bold text-dark"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                <?php
endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Action Area -->
            <div class="text-center">
                <h6 class="fw-bold mb-3">Want to explore more rarities?</h6>
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                    <a href="catalog.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        Continue Shopping <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="account.php" class="btn btn-light btn-lg rounded-pill px-5 border">
                        View My Collection
                    </a>
                </div>
                <p class="text-muted smallest mt-4 mb-0">Help center available 24/7 if you have any questions regarding this order.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
