<?php
/**
 * Admin Payment Verification
 */
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = getOrderDetails($pdo, $orderId);

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$order['user_id']]);
$customer = $stmt->fetch();

// Get payment details
$stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$orderId]);
$payment = $stmt->fetch();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed.");
    }

    $action = $_POST['action'];
    $newStatus = ($action == 'approve') ? 'paid' : 'failed';
    $orderStatus = ($action == 'approve') ? 'processing' : 'pending';

    try {
        $pdo->beginTransaction();

        // Update order status
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$orderStatus, $orderId]);

        // Update payment status if exists
        if ($payment) {
            $stmt = $pdo->prepare("UPDATE payments SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $payment['id']]);
        }
        else if ($order['payment_method'] == 'cod' && $action == 'approve') {
            // For COD, we might just mark as paid when delivery confirmed, but here we'll allow admin to mark as paid
            $stmt = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
            $stmt->execute([$orderId]);
        }

        // Handle Marketplace Item Status Transitions
        if ($order['order_type'] == 'marketplace') {
            if ($action == 'approve') {
                // When payment is approved, mark items as SOLD
                $stmt = $pdo->prepare("
                    UPDATE user_items ui 
                    JOIN order_items oi ON ui.id = oi.user_item_id 
                    SET ui.status = 'sold' 
                    WHERE oi.order_id = ?
                ");
                $stmt->execute([$orderId]);
            }
            else if ($action == 'reject') {
                // If payment fails/rejected, return items to ACTIVE
                $stmt = $pdo->prepare("
                    UPDATE user_items ui 
                    JOIN order_items oi ON ui.id = oi.user_item_id 
                    SET ui.status = 'active' 
                    WHERE oi.order_id = ?
                ");
                $stmt->execute([$orderId]);
            }
        }

        $pdo->commit();
        $message = successMessage("Order #$orderId has been updated to " . strtoupper($action == 'approve' ? 'Processing/Paid' : 'Failed') . ".");

        // Refresh order data
        $order = getOrderDetails($pdo, $orderId);
        $stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$orderId]);
        $payment = $stmt->fetch();
    }
    catch (Exception $e) {
        $pdo->rollBack();
        $message = errorMessage("Failed to update status: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Audit | Management Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --primary-dark: #0f172a;
            --accent-indigo: #6366f1;
            --slate-600: #475569;
            --slate-800: #1e293b;
            --radius-xl: 1.25rem;
            --radius-lg: 0.875rem;
        }
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: var(--bg-body);
            color: var(--slate-800);
        }
        .navbar-admin {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1rem 1.5rem;
        }
        .audit-card {
            border: none;
            border-radius: var(--radius-xl);
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -2px rgba(0,0,0,0.02);
            overflow: hidden;
        }
        .detail-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }
        .detail-value {
            font-size: 1rem;
            color: var(--slate-800);
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .payment-proof-img {
            max-width: 100%;
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            border: 8px solid #fff;
            transition: transform 0.3s ease;
        }
        .payment-proof-img:hover {
            transform: scale(1.02);
        }
        .bg-indigo-soft { background: #eef2ff; color: #6366f1; }
        .bg-amber-soft { background: #fffbeb; color: #f59e0b; }
        
        .animate-up {
            animation: slideUp 0.5s ease-out forwards;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <div class="bg-indigo-soft p-2 rounded-3 me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="bi bi-shield-lock-fill" style="font-size: 1.2rem;"></i>
                </div>
                <span>CONSOLE <span class="text-white-50 small fw-light">v2.0</span></span>
            </a>
            <div class="ms-auto">
                <a href="orders.php" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-500">
                    <i class="bi bi-arrow-left me-1"></i> Return to Registry
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5 animate-up">
        <div class="mb-5">
            <h6 class="text-accent-indigo fw-bold text-uppercase smallest letter-spacing-2 mb-2">Audit Process</h6>
            <h1 class="display-6 fw-bold mb-0">Reviewing Order #<?php echo $orderId; ?></h1>
        </div>

        <?php echo $message; ?>

        <div class="row g-4">
            <!-- Order Details -->
            <div class="col-lg-5">
                <div class="card audit-card">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Summary Breakdown</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="detail-label">Valuation</div>
                                <div class="h3 fw-bold text-dark mb-0"><?php echo formatPrice($order['total']); ?></div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="detail-label">Order Status</div>
                                <span class="badge bg-amber-soft border border-warning border-opacity-25 px-3 py-2 fw-600 rounded-pill text-uppercase smallest">
                                    <?php echo $order['status']; ?>
                                </span>
                            </div>
                        </div>

                        <div class="py-3 px-4 bg-light rounded-4 mb-4">
                            <div class="detail-label">Settlement Gateway</div>
                            <div class="fw-bold text-dark"><i class="bi bi-credit-card-2-front me-2"></i><?php echo strtoupper($order['payment_method']); ?></div>
                        </div>

                        <div class="detail-label">Customer Profile</div>
                        <div class="detail-value">
                            <div class="fw-bold fs-5"><?php echo htmlspecialchars($customer['full_name']); ?></div>
                            <div class="text-muted small"><?php echo htmlspecialchars($customer['email']); ?></div>
                        </div>

                        <div class="detail-label">Logistics Destination</div>
                        <div class="detail-value small">
                            <div class="bg-light p-3 rounded-3 border-start border-indigo border-4">
                                <span class="fw-bold"><?php echo htmlspecialchars($order['shipping_name']); ?></span><br>
                                <?php echo htmlspecialchars($order['shipping_address']); ?>,<br>
                                <?php echo htmlspecialchars($order['shipping_city']); ?> <?php echo htmlspecialchars($order['shipping_postal_code']); ?><br>
                                <div class="mt-2 text-primary fw-600">
                                    <i class="bi bi-telephone-fill me-1"></i> <?php echo htmlspecialchars($order['shipping_phone']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Evidence & Actions -->
            <div class="col-lg-7">
                <div class="card audit-card">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Evidence Evidence Hub</h5>
                    </div>
                    <div class="card-body p-4 p-lg-5">
                        <div class="text-center mb-5">
                            <?php if ($payment && $payment['proof_file']): ?>
                                <h6 class="detail-label mb-4 text-center">Digital Transaction Receipt</h6>
                                <a href="../<?php echo htmlspecialchars($payment['proof_file']); ?>" target="_blank">
                                    <img src="../<?php echo htmlspecialchars($payment['proof_file']); ?>" 
                                         class="payment-proof-img" 
                                         onerror="this.src='https://via.placeholder.com/600x600?text=Receipt+Not+Available'">
                                </a>
                                <p class="text-muted small mt-4 mb-0">Captured on: <?php echo date('M d, Y | h:i A', strtotime($payment['created_at'])); ?></p>
                            <?php
elseif ($order['payment_method'] == 'cod'): ?>
                                <div class="py-5">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                        <i class="bi bi-truck display-4 text-muted"></i>
                                    </div>
                                    <h4 class="fw-bold">Cash On Delivery</h4>
                                    <p class="text-muted small mx-auto" style="max-width: 300px;">This order is slated for physical collection. Approve to proceed with fulfillment.</p>
                                </div>
                            <?php
else: ?>
                                <div class="py-5">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                        <i class="bi bi-camera display-4 text-muted"></i>
                                    </div>
                                    <h4 class="fw-bold text-muted">Pending Evidence</h4>
                                    <p class="text-muted small mx-auto" style="max-width: 300px;">No digital receipt has been cross-referenced for this <?php echo strtoupper($order['payment_method']); ?> transaction yet.</p>
                                </div>
                            <?php
endif; ?>
                        </div>

                        <form method="POST" class="border-top pt-5">
                            <?php echo csrfField(); ?>
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <button type="submit" name="action" value="approve" 
                                            class="btn btn-primary btn-lg w-100 rounded-4 shadow-sm fw-bold py-3" 
                                            <?php echo($order['status'] == 'paid' || $order['status'] == 'processing') ? 'disabled' : ''; ?>>
                                        <i class="bi bi-shield-check me-2"></i> Authorize Transaction
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" name="action" value="reject" 
                                            class="btn btn-outline-danger btn-lg w-100 rounded-4 py-3 fw-600" 
                                            <?php echo($order['status'] == 'failed' || (!$payment && $order['payment_method'] != 'cod')) ? 'disabled' : ''; ?>>
                                        Decline
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light p-4 text-center border-0">
                        <p class="smallest text-muted mb-0">
                            <i class="bi bi-info-circle me-1"></i> Authorized actions will trigger automated logistics protocols.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

