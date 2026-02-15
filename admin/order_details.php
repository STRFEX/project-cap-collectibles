<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF token validation failed");
    }

    $newStatus = sanitize($_POST['status']);
    
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        
        $success = "Order status updated successfully.";
    } catch (PDOException $e) {
        $error = "Error updating status: " . $e->getMessage();
    }
}

// Fetch Order Details
$stmt = $pdo->prepare("
    SELECT o.*, u.full_name as buyer_name, u.email as buyer_email, u.id as buyer_id,
           s.full_name as seller_name, s.email as seller_email
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    LEFT JOIN users s ON o.seller_id = s.id
    WHERE o.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Fetch Order Items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

// Fetch Payment Info
$stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$orderId]);
$payment = $stmt->fetch();

$pageTitle = 'Order Details #' . $order['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order['id']; ?> | Collectibles Shop</title>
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
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <a href="orders.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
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
                    </div>
                    <h1 class="h2 fw-bold mb-0">Order #<?php echo $order['id']; ?></h1>
                    <div class="text-muted small mt-1">Placed on <?php echo date('F d, Y \a\t h:i A', strtotime($order['order_date'])); ?></div>
                </div>
            </header>

            <div class="row g-4">
                <!-- Order Items & Status -->
                <div class="col-lg-8">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="fw-bold mb-0">Order Items</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3 border-0 detail-label">Product</th>
                                        <th class="py-3 border-0 detail-label text-center">Qty</th>
                                        <th class="py-3 border-0 detail-label text-end">Price</th>
                                        <th class="pe-4 py-3 border-0 detail-label text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center overflow-hidden" style="width: 48px; height: 48px;">
                                                    <?php if ($item['image']): ?>
                                                        <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" class="w-100 h-100 object-fit-cover" alt="">
                                                    <?php else: ?>
                                                        <i class="bi bi-box-seam text-secondary"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                                    <div class="tiny text-muted"><?php echo $item['item_type'] == 'marketplace' ? 'Marketplace' : 'Store Product'; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center"><?php echo $item['quantity']; ?></td>
                                        <td class="py-3 text-end"><?php echo formatPrice($item['price']); ?></td>
                                        <td class="pe-4 py-3 text-end fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-light border-top">
                                    <tr>
                                        <td colspan="3" class="text-end py-3 detail-label">Total Amount</td>
                                        <td class="pe-4 py-3 text-end fw-bold h5 mb-0 text-primary"><?php echo formatPrice($order['total']); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Status Update -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="fw-bold mb-0">Manage Status</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="" method="POST" class="row g-3">
                                <?php echo csrfField(); ?>
                                <div class="col-md-8">
                                    <label class="form-label detail-label">Update Order Status</label>
                                    <select name="status" class="form-select rounded-3">
                                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="paid" <?php echo $order['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        <option value="failed" <?php echo $order['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" name="update_status" class="btn btn-primary w-100 rounded-3">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Customer Details -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="fw-bold mb-0">Buyer Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="detail-label d-block mb-1">Full Name</label>
                                <div class="fw-bold text-dark h6 mb-0"><?php echo htmlspecialchars($order['buyer_name']); ?></div>
                            </div>
                            <div class="mb-4">
                                <label class="detail-label d-block mb-1">Email Address</label>
                                <a href="mailto:<?php echo htmlspecialchars($order['buyer_email']); ?>" class="text-decoration-none"><?php echo htmlspecialchars($order['buyer_email']); ?></a>
                            </div>
                            <hr class="opacity-10 mb-4">
                            <h6 class="fw-bold text-uppercase small letter-spacing-1 mb-3">Shipping Details</h6>
                            <div class="mb-3">
                                <label class="detail-label d-block mb-1">Recipient</label>
                                <span class="text-dark"><?php echo htmlspecialchars($order['shipping_name']); ?></span>
                            </div>
                            <div class="mb-3">
                                <label class="detail-label d-block mb-1">Phone</label>
                                <span class="text-dark"><?php echo htmlspecialchars($order['shipping_phone']); ?></span>
                            </div>
                            <div class="mb-0">
                                <label class="detail-label d-block mb-1">Address</label>
                                <div class="text-muted small">
                                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br>
                                    <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="fw-bold mb-0">Payment Details</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="detail-label d-block mb-1">Method</label>
                                <span class="badge bg-light text-dark border rounded-pill px-3"><?php echo strtoupper($order['payment_method']); ?></span>
                            </div>
                            <div class="mb-0">
                                <label class="detail-label d-block mb-1">Transaction Ref</label>
                                <?php if ($payment): ?>
                                    <div class="fw-bold text-dark small font-monospace"><?php echo htmlspecialchars($payment['transaction_reference']); ?></div>
                                    <div class="mt-3">
                                        <a href="verify_payment.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary w-100 rounded-pill">
                                            Verify Transaction
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small italic">No payment record found</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
