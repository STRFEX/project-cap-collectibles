<?php
/**
 * Shopping Cart Page
 * View, update, and manage cart items
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF verification
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed.");
    }

    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $key => $quantity) {
            // Key is format "type_id" or we use separate arrays
            // For simplicity, I'll update the form to send type
            if (isset($_POST['item_types'][$key])) {
                updateCart(intval($_POST['item_ids'][$key]), intval($quantity), $_POST['item_types'][$key]);
            }
        }
        $_SESSION['success_message'] = 'Cart updated successfully!';
        header('Location: cart.php');
        exit;
    }

    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $itemId = intval($_POST['item_id']);
        $type = sanitize($_POST['item_type'] ?? 'store');
        $quantity = intval($_POST['quantity'] ?? 1);

        if ($itemId > 0) {
            addToCart($itemId, $quantity, $type);
            $_SESSION['success_message'] = 'Item added to your collection!';
            header('Location: cart.php');
            exit;
        }
    }

    if (isset($_POST['remove_item'])) {
        removeFromCart(intval($_POST['item_id']), $_POST['item_type']);
        $_SESSION['success_message'] = 'Item removed from cart.';
        header('Location: cart.php');
        exit;
    }

    if (isset($_POST['clear_cart'])) {
        clearCart();
        $_SESSION['success_message'] = 'Cart cleared.';
        header('Location: cart.php');
        exit;
    }
}

// Get cart items
$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($cartItems);

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-dark fw-bold">Shopping Cart</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="display-5 fw-bold mb-0"><i class="bi bi-cart3 me-2 text-accent"></i> Shopping Cart</h1>
            <p class="text-muted">Review your selected collectibles</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-4 p-3 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div><?php echo htmlspecialchars($_SESSION['success_message']); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php
endif; ?>

    <?php if (count($cartItems) > 0): ?>
        <div class="row g-5">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="bg-light border-bottom">
                                <tr class="text-muted smallest text-uppercase fw-bold">
                                    <th class="ps-4 py-3" style="width: 400px;">Item Details</th>
                                    <th class="py-3 text-center" style="width: 150px;">Quantity</th>
                                    <th class="py-3 text-end" style="width: 120px;">Price</th>
                                    <th class="pe-4 py-3 text-end" style="width: 80px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $i => $item):
        $link = ($item['item_type'] == 'store') ? "product.php?id=" . $item['id'] : "marketplace_item.php?id=" . $item['id'];
        $uniqueKey = $item['item_type'] . '_' . $item['id'];
?>
                                    <tr class="border-bottom border-light">
                                        <td class="ps-4 py-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-3 border border-light p-1 me-4 bg-white" style="width: 80px; height: 80px;">
                                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                         class="img-fluid w-100 h-100" style="object-fit: contain;"
                                                         onerror="this.src='https://via.placeholder.com/80x80?text=Item'">
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-1">
                                                        <a href="<?php echo $link; ?>" class="text-dark text-decoration-none hover-accent">
                                                            <?php echo htmlspecialchars($item['name']); ?>
                                                        </a>
                                                    </h6>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge <?php echo $item['item_type'] == 'store' ? 'bg-primary' : 'bg-indigo'; ?> smallest px-2"><?php echo htmlspecialchars($item['category']); ?></span>
                                                        <?php if ($item['item_type'] == 'marketplace'): ?>
                                                            <span class="smallest text-muted"><i class="bi bi-person me-1"></i> <?php echo htmlspecialchars($item['seller_name']); ?></span>
                                                        <?php
        endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <form method="POST" class="d-flex justify-content-center">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="item_ids[<?php echo $i; ?>]" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="item_types[<?php echo $i; ?>]" value="<?php echo $item['item_type']; ?>">
                                                <div class="input-group input-group-sm" style="width: 100px;">
                                                    <input type="number" name="quantity[<?php echo $i; ?>]" class="form-control text-center border-light" 
                                                           value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo($item['item_type'] == 'store') ? 99 : 1; ?>" <?php echo($item['item_type'] == 'marketplace') ? 'readonly' : ''; ?>>
                                                    <?php if ($item['item_type'] == 'store'): ?>
                                                        <button type="submit" name="update_cart" class="btn btn-outline-light border-light text-muted">
                                                            <i class="bi bi-arrow-repeat"></i>
                                                        </button>
                                                    <?php
        endif; ?>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="py-4 text-end">
                                            <span class="fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                            <div class="smallest text-muted"><?php echo formatPrice($item['price']); ?> each</div>
                                        </td>
                                        <td class="pe-4 py-4 text-end">
                                            <form method="POST" onsubmit="return confirm('Remove this item?');">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="item_type" value="<?php echo $item['item_type']; ?>">
                                                <button type="submit" name="remove_item" class="btn btn-link text-danger p-0 text-decoration-none">
                                                    <i class="bi bi-trash3 fs-5"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php
    endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="catalog.php" class="btn btn-outline-primary px-4">
                        <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                    </a>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to clear your entire cart?');">
                        <?php echo csrfField(); ?>
                        <button type="submit" name="clear_cart" class="btn btn-outline-danger px-4">
                            <i class="bi bi-trash3 me-2"></i> Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card border-0 bg-white shadow-lg rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-dark text-white py-3 px-4 border-0">
                            <h5 class="fw-bold mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal (<?php echo getCartCount(); ?> items)</span>
                                <span class="fw-bold text-dark"><?php echo formatPrice($cartTotal); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Estimated Shipping</span>
                                <span class="text-success fw-bold">FREE</span>
                            </div>
                            <hr class="my-4 opacity-50">
                            <div class="d-flex justify-content-between align-items-center mb-5">
                                <h5 class="fw-bold mb-0">Total</h5>
                                <h4 class="fw-bold text-accent mb-0"><?php echo formatPrice($cartTotal); ?></h4>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-3">
                                Proceed to Checkout <i class="bi bi-shield-lock ms-2"></i>
                            </a>
                            <p class="smallest text-center text-muted mb-0">
                                <i class="bi bi-lock-fill me-1"></i> Secure Encrypted Checkout
                            </p>
                        </div>
                    </div>
                    
                    <!-- Trust Indicators -->
                    <div class="card border-0 bg-accent-soft rounded-4 p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-patch-check-fill text-accent fs-4 me-3"></i>
                            <h6 class="fw-bold mb-0">Buyer Protection</h6>
                        </div>
                        <p class="smallest text-muted mb-0">
                            All high-value items are fully insured and verified for authenticity before being dispatched to you.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php
else: ?>
        <!-- Empty Cart -->
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border mt-4">
            <div class="mb-4 d-inline-block p-4 rounded-circle bg-light">
                <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
            </div>
            <h2 class="fw-bold mt-2">Your cart is empty</h2>
            <p class="text-muted mb-4 px-4 mx-auto" style="max-width: 400px;">
                It looks like you haven't added any collectibles to your cart yet. Why not explore our latest arrivals?
            </p>
            <a href="catalog.php" class="btn btn-primary btn-lg px-5 py-3 rounded-4 shadow-sm">
                <i class="bi bi-grid-3x3-gap me-2"></i> Browse Products
            </a>
        </div>
    <?php
endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
