<?php
/**
 * Marketplace Item Detail Page
 * Shows details for a user-listed item
 */
require_once 'config.php';
require_once 'includes/functions.php';

$itemId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch item with seller info and optional official product info
$stmt = $pdo->prepare("
    SELECT ui.*, u.full_name as seller_name, u.email as seller_email, u.created_at as seller_joined,
           p.name as official_name
    FROM user_items ui
    JOIN users u ON ui.seller_id = u.id
    LEFT JOIN products p ON ui.product_id = p.id
    WHERE ui.id = ? AND ui.status = 'active'
");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: marketplace.php');
    exit;
}

include 'includes/header.php';
?>

<div class="container py-5 animate-fade-in">
    <!-- Breadcrumb -->
    <nav class="mb-5">
        <ol class="breadcrumb small text-uppercase fw-bold letter-spacing-1">
            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none hover-accent">Home</a></li>
            <li class="breadcrumb-item"><a href="marketplace.php" class="text-muted text-decoration-none hover-accent">Marketplace</a></li>
            <li class="breadcrumb-item active text-accent"><?php echo htmlspecialchars($item['name']); ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Visual Presentation -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 100px;">
                <div class="bg-light p-4 text-center">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded-4 shadow-sm" style="max-height: 600px;" onerror="this.src='https://via.placeholder.com/600x600?text=No+Visualization'">
                </div>
            </div>
        </div>

        <!-- Specifications & Purchase -->
        <div class="col-lg-5">
            <div class="mb-4">
                <span class="badge border text-accent border-accent rounded-pill px-4 py-2 mb-3 font-weight-600 smallest text-uppercase letter-spacing-1">
                    Verified Member Listing
                </span>
                <h1 class="display-5 fw-bold mb-2"><?php echo htmlspecialchars($item['name']); ?></h1>
                
                <?php if ($item['product_id']): ?>
                    <div class="mb-3">
                        <span class="smallest text-muted text-uppercase fw-bold d-block mb-1">Official Reference</span>
                        <a href="product_details.php?id=<?php echo $item['product_id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold">
                            <i class="bi bi-info-circle me-1"></i> Based on: <?php echo htmlspecialchars($item['official_name']); ?>
                        </a>
                    </div>
                <?php
endif; ?>

                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="badge bg-primary rounded-pill px-3"><?php echo htmlspecialchars($item['category']); ?></span>
                    <span class="badge bg-light text-muted border rounded-pill px-3"><?php echo htmlspecialchars($item['item_condition']); ?> Condition</span>
                </div>
                <h2 class="display-6 fw-bold text-primary mb-4"><?php echo formatPrice($item['price']); ?></h2>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-muted text-uppercase smallest letter-spacing-1 mb-3">Authenticity Verification</h6>
                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                    <div class="bg-white p-2 rounded-2 me-3 shadow-sm">
                        <i class="bi bi-person-badge text-primary fs-4"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0">Listed by member</p>
                        <h6 class="fw-bold mb-0">
                            <a href="seller_profile.php?id=<?php echo $item['seller_id']; ?>" class="text-decoration-none text-dark hover-accent">
                                <?php echo htmlspecialchars($item['seller_name']); ?>
                            </a>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="smallest text-muted">Joined <?php echo date('M Y', strtotime($item['seller_joined'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h6 class="fw-bold text-muted text-uppercase smallest letter-spacing-1 mb-3">Item Specification</h6>
                <p class="text-slate-600 lh-lg"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
            </div>

            <div class="d-grid gap-3 mb-5">
                <form action="cart.php" method="POST" class="w-100">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="item_type" value="marketplace">
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-bag-plus me-2"></i> Add to Collection
                    </button>
                </form>
                <div class="text-center">
                    <p class="smallest text-muted mb-0">
                        <i class="bi bi-shield-check me-1"></i> Secondary market transaction protected by Secure Audit.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
