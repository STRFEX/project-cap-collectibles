<?php
/**
 * Product Catalog Page
 * Search, filter, and browse all products with pagination
 */
require_once 'config.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Pagination settings
$itemsPerPage = 12;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $itemsPerPage;

// Build query based on filters
$where = [];
$params = [];

// Search filter
if (!empty($_GET['search'])) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $searchTerm = '%' . $_GET['search'] . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Category filter
if (!empty($_GET['category'])) {
    $where[] = "category = ?";
    $params[] = $_GET['category'];
}

// Price range filters
if (!empty($_GET['min_price'])) {
    $where[] = "price >= ?";
    $params[] = floatval($_GET['min_price']);
}

if (!empty($_GET['max_price'])) {
    $where[] = "price <= ?";
    $params[] = floatval($_GET['max_price']);
}

// Construct SQL
$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
$sql = "SELECT * FROM products $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $itemsPerPage;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get total count for pagination
$countSql = "SELECT COUNT(*) FROM products $whereClause";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute(array_slice($params, 0, -2)); // Exclude LIMIT and OFFSET params
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $itemsPerPage);

// Get all categories for filter
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="container py-5 animate-fade-in">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb small text-uppercase fw-bold letter-spacing-1">
            <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none hover-accent">Home</a></li>
            <li class="breadcrumb-item active text-accent" aria-current="page">Catalog</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold m-0">Filters</h5>
                    <a href="catalog.php" class="small text-muted text-decoration-none hover-accent">Clear All</a>
                </div>
                
                <form method="GET" action="catalog.php">
                    <!-- Search -->
                    <div class="mb-5">
                        <label class="small fw-bold text-muted text-uppercase mb-3 d-block">Search Keyword</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                   placeholder="Rare cards, coins..." 
                                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="mb-5">
                        <label class="small fw-bold text-muted text-uppercase mb-3 d-block">Category</label>
                        <select name="category" class="form-select border-0 bg-white shadow-sm">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>" 
                                        <?php echo(isset($_GET['category']) && $_GET['category'] == $category) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category); ?>
                                </option>
                            <?php
endforeach; ?>
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-5">
                        <label class="small fw-bold text-muted text-uppercase mb-3 d-block">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control border-0 bg-white shadow-sm" 
                                       placeholder="Min" step="0.01" 
                                       value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control border-0 bg-white shadow-sm" 
                                       placeholder="Max" step="0.01" 
                                       value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm">
                        Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <!-- Results Info Bar -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
                <div>
                    <h2 class="fw-bold mb-1">
                        <?php echo !empty($_GET['category']) ? htmlspecialchars($_GET['category']) : 'All Items'; ?>
                    </h2>
                    <p class="small text-muted mb-0">
                        Displaying <?php echo count($products); ?> of <?php echo $totalProducts; ?> collectibles
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="small text-muted">Sort:</span>
                    <select class="form-select form-select-sm border-0 bg-white shadow-sm" style="width: auto;">
                        <option>Recommended</option>
                        <option>Newest Arrivals</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <?php if (count($products) > 0): ?>
                <div class="row g-4 mb-5">
                    <?php foreach ($products as $product): ?>
                        <div class="col-sm-6 col-lg-4">
                            <div class="card product-card border-0 shadow-sm hover-lift">
                                <div class="product-image-wrapper position-relative">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         class="product-image"
                                         onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                                    <?php if ($product['stock'] <= 5 && $product['stock'] > 0): ?>
                                        <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 shadow-sm">
                                            Limited Stock
                                        </span>
                                    <?php
        endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="mb-2">
                                        <span class="badge badge-soft-primary"><?php echo htmlspecialchars($product['category']); ?></span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2 text-truncate" title="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </h6>
                                    <p class="small text-muted mb-4 line-clamp-2" style="height: 2.5rem; overflow: hidden;">
                                        <?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...
                                    </p>
                                    <div class="mt-auto pt-3 border-top border-light">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="h6 fw-bold text-dark m-0"><?php echo formatPrice($product['price']); ?></span>
                                            <span class="smallest <?php echo $product['stock'] > 0 ? 'text-success' : 'text-danger'; ?> fw-bold text-uppercase">
                                                <?php echo $product['stock'] > 0 ? 'In Stock' : 'Sold Out'; ?>
                                            </span>
                                        </div>
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary w-100 btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
    endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Product pagination" class="mt-5">
                        <ul class="pagination pagination-sm justify-content-center gap-2">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link border-0 shadow-sm rounded-3 px-3" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == 1 || $i == $totalPages || abs($i - $page) <= 2): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link border-0 shadow-sm rounded-3 px-3 <?php echo $i == $page ? 'bg-primary text-white' : 'bg-white text-dark'; ?>" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php
            elseif (abs($i - $page) == 3): ?>
                                    <li class="page-item disabled"><span class="page-link border-0 bg-transparent">...</span></li>
                                <?php
            endif; ?>
                            <?php
        endfor; ?>
                            <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                                <a class="page-link border-0 shadow-sm rounded-3 px-3" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php
    endif; ?>

            <?php
else: ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0">
                    <i class="bi bi-search display-1 text-light mb-4 d-block"></i>
                    <h3 class="fw-bold">No items match your search</h3>
                    <p class="text-muted mb-4">Try removing some filters or using different keywords.</p>
                    <a href="catalog.php" class="btn btn-primary px-5 rounded-pill">
                        Clear All Filters
                    </a>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
