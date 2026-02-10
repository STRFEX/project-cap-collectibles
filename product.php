<?php
/**
 * Product Detail Page
 * Display full product information with add to cart functionality
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    // Fix: Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed. Please refresh and try again.");
    }

    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    if ($productId > 0 && $quantity > 0) {
        addToCart($productId, $quantity);
        $_SESSION['success_message'] = 'Product added to cart successfully!';
        header('Location: cart.php');
        exit;
    }
}

// Get product ID from URL
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productId <= 0) {
    header('Location: catalog.php');
    exit;
}

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: catalog.php');
    exit;
}

// Fetch related products (same category, exclude current)
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $productId]);
$relatedProducts = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5 animate-fade-in">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb small text-uppercase fw-bold letter-spacing-1">
            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none hover-accent">Home</a></li>
            <li class="breadcrumb-item"><a href="catalog.php" class="text-muted text-decoration-none hover-accent">Catalog</a></li>
            <li class="breadcrumb-item active text-accent" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <!-- Product Details -->
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg overflow-hidden rounded-4 bg-white p-5 text-center">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="img-fluid mx-auto"
                     style="max-height: 500px; object-fit: contain;"
                     onerror="this.src='https://via.placeholder.com/600x600?text=No+Image'">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-5">
            <div class="ps-lg-4">
                <div class="mb-3">
                    <span class="badge badge-soft-primary px-3 py-2"><?php echo htmlspecialchars($product['category']); ?></span>
                </div>
                <h1 class="fw-bold mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="d-flex align-items-center mb-5 pb-4 border-bottom border-light">
                    <h2 class="text-accent fw-bold mb-0 me-4"><?php echo formatPrice($product['price']); ?></h2>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="badge badge-soft-success px-3 py-2">
                           <i class="bi bi-check2-circle me-1"></i> Ready to Ship
                        </span>
                    <?php
else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                           <i class="bi bi-x-circle me-1"></i> Sold Out
                        </span>
                    <?php
endif; ?>
                </div>

                <div class="mb-5">
                    <h6 class="small fw-bold text-muted text-uppercase mb-3">Item Description</h6>
                    <p class="text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                </div>

                <!-- Add to Cart Form -->
                <?php if ($product['stock'] > 0): ?>
                    <div class="card border-0 bg-white shadow-sm rounded-4 p-4 mb-5">
                        <form method="POST">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <div class="row g-3">
                                <div class="col-4">
                                    <label for="quantity" class="small fw-bold text-muted text-uppercase mb-2 d-block">Qty</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control text-center border-light py-3" 
                                           value="1" min="1" max="<?php echo $product['stock']; ?>">
                                </div>
                                <div class="col-8">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">&nbsp;</label>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg w-100 py-3 shadow-sm">
                                        <i class="bi bi-bag-plus me-2"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                            <?php if ($product['stock'] <= 5): ?>
                                <p class="text-warning small fw-bold mt-3 mb-0">
                                    <i class="bi bi-lightning-fill me-1"></i> Only <?php echo $product['stock']; ?> items remaining!
                                </p>
                            <?php
    endif; ?>
                        </form>
                    </div>
                <?php
else: ?>
                    <div class="alert bg-soft rounded-4 p-4 mb-5 d-flex align-items-center">
                        <i class="bi bi-bell-fill fs-3 text-muted me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Restocking Soon</h6>
                            <p class="small text-muted mb-0">This item is currently unavailable. Follow us for restock updates.</p>
                        </div>
                    </div>
                <?php
endif; ?>

                <!-- Specs -->
                <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-light border-0 px-4 py-3">
                        <h6 class="mb-0 fw-bold small text-uppercase text-muted">Specifications</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <tbody class="small">
                                <tr>
                                    <td class="ps-4 py-3 text-muted fw-bold" style="width: 150px;">Authentication</td>
                                    <td class="pe-4 py-3">Guaranteed Authentic</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-3 text-muted fw-bold">Availability</td>
                                    <td class="pe-4 py-3"><?php echo $product['stock'] > 0 ? "In Stock ({$product['stock']})" : 'Out of Stock'; ?></td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-3 text-muted fw-bold">SKU</td>
                                    <td class="pe-4 py-3 text-monospace">PRD-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (count($relatedProducts) > 0): ?>
        <div class="mt-5 pt-5">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h3 class="fw-bold m-0">Recommended for You</h3>
                <a href="catalog.php?category=<?php echo urlencode($product['category']); ?>" class="small text-accent text-decoration-none fw-bold">View more</a>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $relatedProduct): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card product-card border-0 shadow-sm hover-lift">
                            <div class="product-image-wrapper">
                                <img src="<?php echo htmlspecialchars($relatedProduct['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($relatedProduct['name']); ?>" 
                                     class="product-image"
                                     onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                            </div>
                            <div class="card-body p-4">
                                <h6 class="fw-bold text-dark mb-3 text-truncate"><?php echo htmlspecialchars($relatedProduct['name']); ?></h6>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top border-light">
                                    <span class="fw-bold text-dark"><?php echo formatPrice($relatedProduct['price']); ?></span>
                                    <a href="product.php?id=<?php echo $relatedProduct['id']; ?>" class="btn btn-outline-primary btn-sm px-3">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
    endforeach; ?>
            </div>
        </div>
    <?php
endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
