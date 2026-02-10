<?php
/**
 * Seller Profile Page
 * Shows information about a member and their active listings
 */
require_once 'config.php';
require_once 'includes/functions.php';

$sellerId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch seller info
$stmt = $pdo->prepare("SELECT full_name, created_at FROM users WHERE id = ?");
$stmt->execute([$sellerId]);
$seller = $stmt->fetch();

if (!$seller) {
    header('Location: marketplace.php');
    exit;
}

// Fetch active listings for this seller
$stmt = $pdo->prepare("SELECT * FROM user_items WHERE seller_id = ? AND status = 'active' ORDER BY created_at DESC");
$stmt->execute([$sellerId]);
$listings = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row g-5">
        <!-- Seller Identity -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center sticky-top" style="top: 100px;">
                <div class="mb-4">
                    <div class="bg-primary-subtle d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person text-primary display-6"></i>
                    </div>
                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($seller['full_name']); ?></h4>
                    <p class="text-muted small">Verified Collector</p>
                </div>
                
                <div class="d-flex justify-content-center gap-4 py-3 border-top border-bottom mb-4">
                    <div class="text-center">
                        <h5 class="fw-bold mb-0"><?php echo count($listings); ?></h5>
                        <span class="smallest text-uppercase text-muted">Active</span>
                    </div>
                </div>

                <div class="text-start mb-4">
                    <h6 class="smallest fw-bold text-muted text-uppercase letter-spacing-1 mb-2">Member Since</h6>
                    <p class="small text-dark fw-500 mb-0"><?php echo date('M d, Y', strtotime($seller['created_at'])); ?></p>
                </div>

                <div class="alert bg-indigo-soft border-0 rounded-3 text-start small mb-0">
                    <i class="bi bi-shield-check me-2"></i> Integrity verified by console audit system. Transactions are secured.
                </div>
            </div>
        </div>

        <!-- Seller Listings -->
        <div class="col-lg-8">
            <h5 class="fw-bold mb-4">Active Collection (<?php echo count($listings); ?> Items)</h5>
            
            <?php if (empty($listings)): ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-box-seam display-4 text-light mb-3 d-block"></i>
                    <p class="text-muted mb-0">This seller has no active listings at the moment.</p>
                </div>
            <?php
else: ?>
                <div class="row g-4">
                    <?php foreach ($listings as $item): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-card">
                                <div class="position-relative">
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top object-fit-cover" style="height: 200px;" onerror="this.src='https://via.placeholder.com/300x200?text=Listing'">
                                    <span class="badge bg-white text-dark position-absolute top-0 end-0 m-3 shadow-sm rounded-pill fw-bold" style="font-size: 0.65rem;">
                                        <?php echo htmlspecialchars($item['item_condition']); ?>
                                    </span>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="mb-1">
                                        <span class="smallest text-uppercase fw-bold text-accent"><?php echo htmlspecialchars($item['category']); ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-3 text-truncate"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-primary"><?php echo formatPrice($item['price']); ?></span>
                                        <a href="marketplace_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
    endforeach; ?>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
