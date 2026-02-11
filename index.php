<?php
/**
 * Homepage - Landing Page with Featured Products
 * Displays hero section, categories, and featured collectibles
 */
require_once 'config.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch featured products (latest 8 items)
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll();

// Categories
$categories = [
    'Pokemon Cards' => '🎴',
    'Stamps' => '✉️',
    'Coins' => '🪙',
    'Vintage Toys' => '🚀',
    'Trading Cards' => '🃏'
];
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate-fade-in">
                <span class="hero-subtitle">Premium Trading & Collectibles</span>
                <h1 class="display-3 fw-bold mb-4">The Standard for <span class="text-accent">Collectors.</span></h1>
                <p class="lead text-muted mb-5" style="font-size: 1.15rem;">
                    Discover rare items, verified authentic by experts. From vintage Pokemon cards to historical coins, your collection starts here.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="catalog.php" class="btn btn-primary btn-lg shadow-sm">
                        Explore Catalog <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="register.php" class="btn btn-outline-primary btn-lg">
                        Create Account
                    </a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="position-relative">
                    <div class="bg-accent-soft position-absolute top-50 start-50 translate-middle rounded-circle" style="width: 400px; height: 400px; filter: blur(80px); opacity: 0.5;"></div>
                    <div class="card border-0 shadow-xl overflow-hidden rounded-4 animate-fade-in" style="transform: rotate(-2deg);">
                        <img src="https://images.unsplash.com/photo-1613771404784-3a5686aa2be3?auto=format&fit=crop&q=80&w=800" class="img-fluid" alt="Collectible Cards">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Categories Section -->
    <section class="mb-5 pb-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="text-accent fw-bold small text-uppercase mb-2 d-block">Collections</span>
                <h2 class="fw-bold m-0">Browse by Category</h2>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $category => $icon): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="catalog.php?category=<?php echo urlencode($category); ?>" class="text-decoration-none">
                        <div class="card text-center border-0 bg-white h-100 py-4 hover-lift">
                            <div class="card-body">
                                <span class="fs-1 mb-3 d-block"><?php echo $icon; ?></span>
                                <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($category); ?></h6>
                            </div>
                        </div>
                    </a>
                </div>
            <?php
endforeach; ?>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="mb-5 pb-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="text-accent fw-bold small text-uppercase mb-2 d-block">Latest Drops</span>
                <h2 class="fw-bold m-0">Featured Items</h2>
            </div>
            <a href="catalog.php" class="btn btn-outline-primary btn-sm px-4">
                View All <i class="bi bi-chevron-right ms-2"></i>
            </a>
        </div>
        
        <?php if (count($featuredProducts) > 0): ?>
            <div class="row g-4">
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card product-card border-0 shadow-sm hover-lift">
                            <div class="product-image-wrapper">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image"
                                     onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="mb-2">
                                    <span class="badge badge-soft-primary"><?php echo htmlspecialchars($product['category']); ?></span>
                                </div>
                                <h6 class="fw-bold text-dark mb-2 text-truncate" title="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </h6>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-light">
                                    <span class="h6 fw-bold text-dark m-0"><?php echo formatPrice($product['price']); ?></span>
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm px-3 py-2">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
    endforeach; ?>
            </div>
        <?php
else: ?>
            <div class="alert bg-soft border-0 text-center py-5 rounded-4">
                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                <h5 class="fw-bold">No products found</h5>
                <p class="text-muted small">Our curators are currently sourcing new rarities. Check back soon!</p>
            </div>
        <?php
endif; ?>
    </section>

    <!-- Trust Markers -->
    <section class="mb-5">
        <div class="card border-0 bg-primary text-white p-5 rounded-4 overflow-hidden shadow-lg">
            <div class="row g-4 position-relative">
                <div class="col-md-4 text-center border-md-end border-white border-opacity-25">
                    <div class="mb-4">
                        <i class="bi bi-patch-check fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Verified Authentic</h5>
                    <p class="small text-white opacity-75 mb-0 mx-auto" style="max-width: 250px;">Every item is inspected by our in-house experts before listing.</p>
                </div>
                <div class="col-md-4 text-center border-md-end border-white border-opacity-25">
                    <div class="mb-4">
                        <i class="bi bi-box-seam fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Insured Shipping</h5>
                    <p class="small text-white opacity-75 mb-0 mx-auto" style="max-width: 250px;">Full insurance coverage on all high-value collectible shipments.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-4">
                        <i class="bi bi-arrow-repeat fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Secure Trading</h5>
                    <p class="small text-white opacity-75 mb-0 mx-auto" style="max-width: 250px;">State-of-the-art encryption protecting every transaction.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
