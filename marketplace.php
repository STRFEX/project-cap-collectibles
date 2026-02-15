<?php
/**
 * Marketplace Page
 * Browse and search items listed by other users
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Build query based on filters
$where = ["status = 'active'"];
$params = [];

// Search filter
if (!empty($_GET['search'])) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $searchTerm = '%' . sanitize($_GET['search']) . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Category filter
if (!empty($_GET['category'])) {
    $where[] = "category = ?";
    $params[] = sanitize($_GET['category']);
}

// Price range
if (!empty($_GET['min_price'])) {
    $where[] = "price >= ?";
    $params[] = floatval($_GET['min_price']);
}
if (!empty($_GET['max_price'])) {
    $where[] = "price <= ?";
    $params[] = floatval($_GET['max_price']);
}

// Construct SQL
$whereClause = 'WHERE ' . implode(' AND ', $where);
$sql = "SELECT ui.*, u.full_name as seller_name 
        FROM user_items ui 
        JOIN users u ON ui.seller_id = u.id 
        $whereClause 
        ORDER BY ui.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

// Get total for display
$totalItems = count($items);

// Get categories for filter
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM user_items WHERE status = 'active' ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<div class="container py-5 animate-fade-in">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
        <div>
            <h6 class="text-primary fw-bold text-uppercase smallest letter-spacing-2 mb-2">Community Exchange</h6>
            <h1 class="display-6 fw-bold mb-0">Marketplace</h1>
            <p class="text-muted small mt-2">Discover rare collectibles listed by our verified members</p>
        </div>
        <div>
            <a href="sell_item.php" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-600">
                <i class="bi bi-tag me-2"></i> Sell Your Own
            </a>
        </div>
    </div>

    <div class="row g-5">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Refine Search</h5>
                <form method="GET">
                    <div class="mb-4">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Keyword</label>
                        <div class="input-group border rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-0 ps-0 shadow-none" placeholder="Search..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Category</label>
                        <select name="category" class="form-select border rounded-3 shadow-none">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo(isset($_GET['category']) && $_GET['category'] == $cat) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php
endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control border rounded-3 shadow-none" placeholder="Min" step="0.01" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control border rounded-3 shadow-none" placeholder="Max" step="0.01" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Apply Filters</button>
                    <a href="marketplace.php" class="btn btn-link w-100 mt-2 text-muted small text-decoration-none">Clear All</a>
                </form>
            </div>
        </div>

        <!-- Marketplace Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="small text-muted fw-500"><?php echo $totalItems; ?> Active Listings Found</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-white border rounded-pill px-3 dropdown-toggle shadow-none" data-bs-toggle="dropdown">Sort By</button>
                    <ul class="dropdown-menu border-0 shadow-lg p-2 rounded-3">
                        <li><a class="dropdown-item rounded-2" href="#">Newest First</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Price: Low to High</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Price: High to Low</a></li>
                    </ul>
                </div>
            </div>

            <?php if ($totalItems > 0): ?>
                <div class="row g-4">
                    <?php foreach ($items as $item): ?>
                        <div class="col-sm-6 col-md-4">
                            <div class="card product-card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                                <div class="position-relative">
                                    <img src="<?php echo SITE_URL . '/' . htmlspecialchars($item['image_url']); ?>" class="card-img-top object-fit-cover" style="height: 220px;" onerror="this.src='https://via.placeholder.com/300x220?text=Listing'">
                                    <span class="badge bg-white text-dark position-absolute top-0 end-0 m-3 shadow-sm rounded-pill fw-bold" style="font-size: 0.7rem;">
                                        <?php echo htmlspecialchars($item['item_condition']); ?>
                                    </span>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="smallest text-uppercase fw-bold text-accent"><?php echo htmlspecialchars($item['category']); ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-2 text-truncate"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <div class="d-flex align-items-center mb-4">
                                        <i class="bi bi-person-circle text-muted me-2 smallest"></i>
                                        <span class="smallest text-muted">Seller: <span class="fw-bold text-dark"><?php echo htmlspecialchars($item['seller_name']); ?></span></span>
                                    </div>
                                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                        <span class="h5 fw-bold m-0 text-primary"><?php echo formatPrice($item['price']); ?></span>
                                        <a href="marketplace_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary rounded-pill px-3">View Item</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
    endforeach; ?>
                </div>
            <?php
else: ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-search display-3 text-light mb-4 d-block"></i>
                    <h4 class="fw-bold">No items found</h4>
                    <p class="text-muted">Adjust your filters or be the first to list an item in this category!</p>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
