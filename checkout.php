<?php
/**
 * Checkout Page
 * Process order and collect shipping information
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

// Get cart items
$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($cartItems);

// Redirect if cart is empty
if (count($cartItems) == 0) {
    header('Location: cart.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fix: Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed. Please refresh and try again.");
    }

    // Collect shipping information
    $shipping_name = sanitize($_POST['shipping_name']);
    $shipping_address = sanitize($_POST['shipping_address']);
    $shipping_city = sanitize($_POST['shipping_city']);
    $shipping_postal_code = sanitize($_POST['shipping_postal_code']);
    $shipping_phone = sanitize($_POST['shipping_phone']);
    $payment_method = sanitize($_POST['payment_method'] ?? '');

    // Validation
    $allowed_methods = ['cod', 'gcash', 'maya'];
    if (empty($shipping_name) || empty($shipping_address) || empty($shipping_city) ||
    empty($shipping_postal_code) || empty($shipping_phone) || !in_array($payment_method, $allowed_methods)) {
        $error = 'All shipping fields and a valid payment method are required.';
    }
    else {
        // Group items by seller for separate orders
        $groupedItems = [];
        foreach ($cartItems as $item) {
            $sellerId = ($item['item_type'] == 'store') ? 0 : $item['seller_id'];
            $groupedItems[$sellerId][] = $item;
        }

        // Begin transaction
        try {
            $pdo->beginTransaction();
            $orderIds = [];

            foreach ($groupedItems as $sellerId => $items) {
                $orderTotal = 0;
                foreach ($items as $item)
                    $orderTotal += $item['subtotal'];
                $orderType = ($sellerId == 0) ? 'store' : 'marketplace';

                // Create order for this seller
                $stmt = $pdo->prepare("
                    INSERT INTO orders (user_id, seller_id, order_type, total, status, shipping_name, shipping_address, 
                                      shipping_city, shipping_postal_code, shipping_phone, payment_method)
                    VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'],
                    $sellerId,
                    $orderType,
                    $orderTotal,
                    $shipping_name,
                    $shipping_address,
                    $shipping_city,
                    $shipping_postal_code,
                    $shipping_phone,
                    $payment_method
                ]);

                $orderId = $pdo->lastInsertId();
                $orderIds[] = $orderId;

                // Insert order items
                foreach ($items as $item) {
                    $stmt = $pdo->prepare("
                        INSERT INTO order_items (order_id, product_id, user_item_id, item_type, quantity, price)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $orderId,
                        ($item['item_type'] == 'store' ? $item['id'] : NULL),
                        ($item['item_type'] == 'marketplace' ? $item['id'] : NULL),
                        $item['item_type'],
                        $item['item_quantity'] ?? $item['quantity'], // Use quantity from cartItems
                        $item['price']
                    ]);

                    // Update stock or item status
                    if ($item['item_type'] == 'store') {
                        $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                        $stmt->execute([$item['quantity'], $item['id']]);
                    }
                    else {
                        // Mark marketplace item as pending
                        $stmt = $pdo->prepare("UPDATE user_items SET status = 'pending' WHERE id = ?");
                        $stmt->execute([$item['id']]);
                    }
                }
            }

            // Commit transaction
            $pdo->commit();

            // Clear cart
            clearCart();

            // Redirect to appropriate next step (using the first order ID for simplicity, or handle multiple)
            $finalOrderId = count($orderIds) > 1 ? 'multiple' : $orderIds[0];

            if ($payment_method == 'cod') {
                header('Location: order_success.php?order_id=' . $orderIds[0] . (count($orderIds) > 1 ? '&multi=1' : ''));
            }
            else {
                header('Location: payment_instructions.php?order_id=' . $orderIds[0] . (count($orderIds) > 1 ? '&multi=1' : ''));
            }
            exit;

        }
        catch (Exception $e) {
            if ($pdo->inTransaction())
                $pdo->rollBack();
            $error = 'Order processing failed: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5 animate-fade-in">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb small text-uppercase fw-bold letter-spacing-1">
            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none hover-accent">Home</a></li>
            <li class="breadcrumb-item"><a href="cart.php" class="text-muted text-decoration-none hover-accent">Cart</a></li>
            <li class="breadcrumb-item active text-accent" aria-current="page">Checkout</li>
        </ol>
    </nav>

    <div class="mb-5">
        <h1 class="fw-bold m-0"><i class="bi bi-shield-lock me-2 text-accent"></i> Finalize Order</h1>
        <p class="text-muted">Secure checkout verified by CollectiblesShop</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
            <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
            <div><?php echo htmlspecialchars($error); ?></div>
        </div>
    <?php
endif; ?>

    <form method="POST" class="needs-validation" novalidate>
        <?php echo csrfField(); ?>
        <div class="row g-5">
            <!-- Delivery Information -->
            <div class="col-lg-7">
                <div class="card border-0 bg-white shadow-sm rounded-4 p-4 p-md-5 mb-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; font-size: 0.9rem;">1</div>
                        <h4 class="fw-bold mb-0">Shipping Details</h4>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Full Name</label>
                            <input type="text" name="shipping_name" class="form-control border-light py-3" placeholder="John Doe" required
                                   value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Phone Number</label>
                            <input type="text" name="shipping_phone" class="form-control border-light py-3" placeholder="+1..." required>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Shipping Address</label>
                            <textarea name="shipping_address" class="form-control border-light py-3" rows="3" placeholder="Street name, landmark..." required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">City</label>
                            <input type="text" name="shipping_city" class="form-control border-light py-3" placeholder="City" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Postal Code</label>
                            <input type="text" name="shipping_postal_code" class="form-control border-light py-3" placeholder="Zip/Postal Code" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mt-5 pt-4 border-top border-light mb-4 text-dark opacity-75">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; font-size: 0.9rem;">2</div>
                        <h4 class="fw-bold mb-0">Payment Method</h4>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-check card border-light shadow-none p-3 mb-0 hover-lift">
                                <input class="form-check-input ms-0 me-3 mt-1" type="radio" name="payment_method" value="cod" id="pay1" checked>
                                <label class="form-check-label w-100 cursor-pointer" for="pay1">
                                    <span class="d-block fw-bold text-dark">Cash on Delivery</span>
                                    <span class="smallest text-muted">Pay securely at your doorstep</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check card border-light shadow-none p-3 mb-0 hover-lift">
                                <input class="form-check-input ms-0 me-3 mt-1" type="radio" name="payment_method" value="gcash" id="pay2">
                                <label class="form-check-label w-100 cursor-pointer" for="pay2">
                                    <span class="d-block fw-bold text-dark">GCash Transfer</span>
                                    <span class="smallest text-muted">Bank or E-wallet confirmation</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Sidebar -->
            <div class="col-lg-5">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card border-0 bg-white shadow-lg rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-dark text-white py-3 px-4 border-0">
                            <h5 class="fw-bold mb-0">Order Review</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Items List -->
                            <div class="mb-4" style="max-height: 250px; overflow-y: auto;">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-3 border border-light p-1 me-3 bg-white" style="width: 50px; height: 50px; flex-shrink: 0;">
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                                 class="img-fluid w-100 h-100" style="object-fit: contain;">
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h6 class="smallest fw-bold mb-0 text-truncate"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <span class="smallest text-muted">Qty: <?php echo $item['quantity']; ?></span>
                                        </div>
                                        <div class="ps-3 text-end">
                                            <span class="smallest fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                        </div>
                                    </div>
                                <?php
endforeach; ?>
                            </div>

                            <div class="border-top border-light pt-4 mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Subtotal</span>
                                    <span class="fw-bold small text-dark"><?php echo formatPrice($cartTotal); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Insured Shipping</span>
                                    <span class="text-success small fw-bold">FREE</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <h5 class="fw-bold mb-0">Final Total</h5>
                                    <h3 class="fw-bold text-accent mb-0"><?php echo formatPrice($cartTotal); ?></h3>
                                </div>
                            </div>
                            
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-3">
                                <i class="bi bi-check2-circle me-2"></i> Confirm Order
                            </button>
                            
                            <div class="bg-light rounded-3 p-3 text-center">
                                <p class="smallest text-muted mb-0">
                                    By placing your order, you agree to our <a href="#" class="text-decoration-none">Privacy Policy</a> and <a href="#" class="text-decoration-none">Terms of Service</a>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
