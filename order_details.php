<?php
/**
 * Order Details Page
 * View full breakdown of a specific order
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Ensure user is logged in
requireLogin();

$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user_id'];

if (!$orderId) {
    header('Location: my_orders.php');
    exit;
}

// Fetch order info
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found or unauthorized access.");
}

// Fetch order items with details
$stmt = $pdo->prepare("
    SELECT oi.*, 
           p.name as p_name, p.image_url as p_image, p.category as p_category,
           ui.name as ui_name, ui.image_url as ui_image, ui.category as ui_category,
           u.full_name as seller_name
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id AND oi.item_type = 'store'
    LEFT JOIN user_items ui ON oi.user_item_id = ui.id AND oi.item_type = 'marketplace'
    LEFT JOIN users u ON ui.seller_id = u.id
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container my-5 pb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_orders.php">Order History</a></li>
            <li class="breadcrumb-item active text-dark fw-bold">Order #<?php echo $orderId; ?></li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Order Details</h1>
            <p class="text-muted">Order placed on <?php echo date('F d, Y \a\t h:i A', strtotime($order['order_date'])); ?></p>
        </div>
        <div class="text-end">
            <?php
$statusColor = 'warning';
if ($order['status'] == 'paid' || $order['status'] == 'processing')
    $statusColor = 'success';
if ($order['status'] == 'shipped' || $order['status'] == 'delivered')
    $statusColor = 'info';
if ($order['status'] == 'failed' || $order['status'] == 'cancelled')
    $statusColor = 'danger';
?>
            <span class="badge bg-<?php echo $statusColor; ?> rounded-pill px-4 py-2 fw-bold text-uppercase fs-6 shadow-sm">
                <?php echo $order['status']; ?>
            </span>
        </div>
    </div>

    <div class="row g-5">
        <!-- Order Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold mb-0">Purchased Items</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted smallest text-uppercase fw-bold">
                                <th class="ps-4 py-3">Product</th>
                                <th class="py-3 text-center">Quantity</th>
                                <th class="pe-4 py-3 text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item):
    $name = ($item['item_type'] == 'store') ? $item['p_name'] : $item['ui_name'];
    $image = ($item['item_type'] == 'store') ? $item['p_image'] : $item['ui_image'];
    $category = ($item['item_type'] == 'store') ? $item['p_category'] : $item['ui_category'];
?>
                                <tr class="border-bottom border-light">
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-3 border border-light p-1 me-3 bg-white" style="width: 60px; height: 60px;">
                                                <img src="<?php echo htmlspecialchars($image); ?>" class="img-fluid w-100 h-100" style="object-fit: contain;">
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($name); ?></h6>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge <?php echo $item['item_type'] == 'store' ? 'bg-primary' : 'bg-indigo'; ?> smallest px-2"><?php echo htmlspecialchars($category); ?></span>
                                                    <?php if ($item['item_type'] == 'marketplace'): ?>
                                                        <span class="smallest text-muted">Sold by: <span class="fw-bold text-dark"><?php echo htmlspecialchars($item['seller_name']); ?></span></span>
                                                    <?php
    endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center">
                                        <span class="fw-bold">x<?php echo $item['quantity']; ?></span>
                                    </td>
                                    <td class="pe-4 py-4 text-end">
                                        <span class="fw-bold text-dark"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                        <div class="smallest text-muted"><?php echo formatPrice($item['price']); ?> each</div>
                                    </td>
                                </tr>
                            <?php
endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="2" class="ps-4 py-3 text-muted fw-bold text-uppercase smallest">Order Total</td>
                                <td class="pe-4 py-3 text-end">
                                    <h4 class="fw-bold text-accent mb-0"><?php echo formatPrice($order['total']); ?></h4>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Context Info for Marketplace Orders -->
            <?php if ($order['order_type'] == 'marketplace'): ?>
                <div class="card border-0 bg-accent-soft rounded-4 p-4 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-info-circle-fill text-accent fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-2">Community Marketplace Order</h6>
                            <p class="small text-muted mb-0">
                                This order contains items from our community sellers. CollectiblesShop acts as a secure escrow provider. 
                                We only release payment to the seller once the item is verified or shipped according to our protection policy.
                            </p>
                        </div>
                    </div>
                </div>
            <?php
endif; ?>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Shipping Info -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 px-4">
                    <h6 class="fw-bold mb-0"><i class="bi bi-truck me-2"></i> Shipping Information</h6>
                </div>
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($order['shipping_name']); ?></h6>
                    <p class="small text-muted mb-3"><?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                    
                    <div class="d-flex mb-2">
                        <i class="bi bi-geo-alt-fill text-muted me-2 small"></i>
                        <p class="small mb-0">
                            <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br>
                            <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-credit-card me-2"></i> Payment Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Method</span>
                        <span class="small fw-bold text-uppercase text-dark"><?php echo str_replace('_', ' ', $order['payment_method']); ?></span>
                    </div>
                    <?php if ($order['payment_method'] != 'cod'): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Proof of Payment</span>
                        <span class="small text-success fw-bold">Verified</span>
                    </div>
                    <?php
endif; ?>
                    <hr class="my-3 opacity-50">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold text-dark">Amount Paid</span>
                        <span class="fw-bold text-primary"><?php echo formatPrice($order['total']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Need Help? -->
            <div class="text-center">
                <p class="small text-muted mb-3">Questions about this order?</p>
                <a href="mailto:support@collectiblesshop.com?subject=Order%20#<?php echo $orderId; ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
