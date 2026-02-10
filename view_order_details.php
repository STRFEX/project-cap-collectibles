<?php
/**
 * View Order Details (Seller Side)
 * Allows sellers to view buyer info and shipping details for their items
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$userId = $_SESSION['user_id'];

// Fetch order and verify seller ownership
$stmt = $pdo->prepare("SELECT o.*, u.full_name as buyer_name, u.email as buyer_email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.seller_id = ?");
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found or unauthorized access.");
}

// Fetch items in this order belonging to this seller
$stmt = $pdo->prepare("
    SELECT oi.*, ui.name, ui.image_url 
    FROM order_items oi 
    JOIN user_items ui ON oi.user_item_id = ui.id 
    WHERE oi.order_id = ? AND ui.seller_id = ?
");
$stmt->execute([$orderId, $userId]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5 animate-fade-in">
    <div class="d-flex align-items-center mb-5">
        <a href="seller_dashboard.php?status=orders" class="btn btn-outline-secondary btn-sm rounded-pill me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h6 class="text-primary fw-bold text-uppercase smallest letter-spacing-2 mb-1">Incoming Transaction</h6>
            <h1 class="h2 fw-bold m-0">Order #<?php echo $orderId; ?></h1>
        </div>
        <div class="ms-auto">
            <span class="badge <?php echo $order['status'] == 'paid' || $order['status'] == 'processing' ? 'bg-success' : 'bg-warning'; ?> rounded-pill px-4 py-2">
                <?php echo strtoupper($order['status']); ?>
            </span>
        </div>
    </div>

    <div class="row g-5">
        <!-- Order Items -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white p-4 border-bottom">
                    <h5 class="fw-bold mb-0">Purchased Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0 small text-uppercase fw-bold text-muted">Item</th>
                                    <th class="py-3 border-0 small text-uppercase fw-bold text-muted text-center">Qty</th>
                                    <th class="pe-4 py-3 border-0 small text-uppercase fw-bold text-muted text-end">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/50?text=NA'">
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center"><?php echo $item['quantity']; ?></td>
                                        <td class="pe-4 py-3 text-end fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                <?php
endforeach; ?>
                            </tbody>
                            <tfoot class="bg-light fw-bold">
                                <tr>
                                    <td colspan="2" class="ps-4 py-3">Your Earnings</td>
                                    <td class="pe-4 py-3 text-end text-primary fs-5"><?php echo formatPrice($order['total']); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="alert bg-primary-subtle border-0 rounded-4 p-4">
                <div class="d-flex">
                    <i class="bi bi-info-circle-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold text-primary mb-1">Fulfillment Instruction</h6>
                        <p class="small mb-0 text-primary-emphasis opacity-75">
                            Please prepare the items for shipment. Only hand over the items once the order status is marked as <strong>PAID</strong> or <strong>PROCESSING</strong>. For GCash/Maya, the payment has been verified by Admin.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buyer & Shipping Info -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="text-muted fw-bold text-uppercase smallest letter-spacing-1 mb-4">Buyer Information</h6>
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-light p-3 rounded-circle me-3">
                        <i class="bi bi-person fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($order['buyer_name']); ?></h6>
                        <p class="small text-muted mb-0"><?php echo htmlspecialchars($order['buyer_email']); ?></p>
                    </div>
                </div>
                
                <h6 class="text-muted fw-bold text-uppercase smallest letter-spacing-1 mb-3 pt-3 border-top">Shipping Address</h6>
                <div class="bg-light p-4 rounded-4 position-relative">
                    <div class="mb-2 fw-bold text-dark"><?php echo htmlspecialchars($order['shipping_name']); ?></div>
                    <div class="small text-muted mb-3">
                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br>
                        <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                    </div>
                    <div class="small text-primary fw-bold">
                        <i class="bi bi-telephone-fill me-1"></i> <?php echo htmlspecialchars($order['shipping_phone']); ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="text-muted fw-bold text-uppercase smallest letter-spacing-1 mb-3">Order Metadata</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Placement Date</span>
                    <span class="small fw-500"><?php echo date('M d, Y h:i A', strtotime($order['order_date'])); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Payment Method</span>
                    <span class="small fw-bold text-uppercase"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small text-muted">Transaction Type</span>
                    <span class="small fw-500">Marketplace Swap</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
