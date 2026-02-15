<?php
/**
 * Edit User Item
 * Allows sellers to update their own listings
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$itemId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user_id'];

// Ownership Check: Fetch item and verify seller_id
$stmt = $pdo->prepare("SELECT * FROM user_items WHERE id = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    die("Item not found.");
}

if ($item['seller_id'] != $userId && !isAdmin()) {
    die("Security Error: Unauthorized access. Ownership verification failed.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF verification
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed.");
    }

    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $category = sanitize($_POST['category']);
    $condition = sanitize($_POST['condition']);
    $status = sanitize($_POST['status']);
    $productId = !empty($_POST['product_id']) ? intval($_POST['product_id']) : null;

    // Validation
    if (empty($name) || empty($description) || $price <= 0 || empty($category) || empty($condition)) {
        $error = 'All fields are required and must be valid.';
    }
    else {
        $imageUrl = $item['image_url']; // Keep existing

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $newImageUrl = uploadProductImage($_FILES['image']);
                if ($newImageUrl === false) {
                    $error = 'Image upload failed. Ensure file is JPG/PNG/GIF and under 5MB.';
                }
                else {
                    // Delete old image if it exists
                    if ($item['image_url'] && file_exists($item['image_url'])) {
                        @unlink($item['image_url']);
                    }
                    $imageUrl = $newImageUrl;
                }
            }
            else {
                switch ($_FILES['image']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error = 'The uploaded file is too large. Max 5MB allowed.';
                        break;
                    default:
                        $error = 'Upload error (Code: ' . $_FILES['image']['error'] . '). Please try again.';
                }
            }
        }

        if (empty($error)) {
            // Update user_items
            $stmt = $pdo->prepare("
                UPDATE user_items 
                SET name = ?, description = ?, price = ?, item_condition = ?, category = ?, image_url = ?, status = ?, product_id = ?
                WHERE id = ? AND seller_id = ?
            ");

            if ($stmt->execute([
            $name,
            $description,
            $price,
            $condition,
            $category,
            $imageUrl,
            $status,
            $productId,
            $itemId,
            $userId
            ])) {
                $success = 'Marketplace listing updated successfully!';
                // Refresh item data
                $stmt = $pdo->prepare("SELECT * FROM user_items WHERE id = ?");
                $stmt->execute([$itemId]);
                $item = $stmt->fetch();
            }
            else {
                $error = 'Failed to update item. Please try again.';
            }
        }
    }
}

// Get categories
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM products UNION SELECT DISTINCT category FROM user_items ORDER BY category");
$allCategories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch store products for referencing
$productsStmt = $pdo->query("SELECT id, name, category, description, image_url FROM products ORDER BY name ASC");
$storeProducts = $productsStmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="seller_dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h1 class="h3 fw-bold m-0">Edit Asset Rendering</h1>
            </div>

            <?php if ($error):
    echo errorMessage($error);
endif; ?>
            <?php if ($success):
    echo successMessage($success);
endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-lg-5">
                    <form method="POST" enctype="multipart/form-data">
                        <?php echo csrfField(); ?>
                        
                        <div class="row g-4">
                            <div class="col-md-12 mb-3">
                                <div class="card border-primary-subtle bg-primary-subtle bg-opacity-10 rounded-4">
                                    <div class="card-body p-4">
                                        <label class="form-label fw-bold small text-uppercase text-primary">
                                            <i class="bi bi-search me-1"></i> Reference Shop Catalog (Optional)
                                        </label>
                                        <select id="productSelect" class="form-select border-0 shadow-sm" name="product_id">
                                            <option value="">-- Template from official store listing --</option>
                                            <?php foreach ($storeProducts as $storeProd): ?>
                                                <option value="<?php echo $storeProd['id']; ?>" 
                                                        <?php echo $item['product_id'] == $storeProd['id'] ? 'selected' : ''; ?>
                                                        data-name="<?php echo htmlspecialchars($storeProd['name']); ?>"
                                                        data-cat="<?php echo htmlspecialchars($storeProd['category']); ?>"
                                                        data-desc="<?php echo htmlspecialchars($storeProd['description']); ?>"
                                                        data-img="<?php echo htmlspecialchars($storeProd['image_url']); ?>">
                                                    <?php echo htmlspecialchars($storeProd['name']); ?> (<?php echo htmlspecialchars($storeProd['category']); ?>)
                                                </option>
                                            <?php
endforeach; ?>
                                        </select>
                                        <p class="smallest text-muted mt-2 mb-0 italic">Selecting a product will auto-fill the title, category, and description.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">Item Title *</label>
                                <input type="text" name="name" id="itemName" class="form-control" required 
                                       value="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Category *</label>
                                <input type="text" name="category" id="itemCategory" class="form-control" list="categoryList" required 
                                       value="<?php echo htmlspecialchars($item['category']); ?>">
                                <datalist id="categoryList">
                                    <?php foreach ($allCategories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat); ?>">
                                    <?php
endforeach; ?>
                                </datalist>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Price ($) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0">$</span>
                                    <input type="number" name="price" class="form-control border-start-0" step="0.01" min="0.01" required 
                                           value="<?php echo htmlspecialchars($item['price']); ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Condition *</label>
                                <select name="condition" class="form-select" required>
                                    <option value="Gem Mint" <?php echo $item['item_condition'] == 'Gem Mint' ? 'selected' : ''; ?>>Gem Mint</option>
                                    <option value="Mint" <?php echo $item['item_condition'] == 'Mint' ? 'selected' : ''; ?>>Mint / Near Mint</option>
                                    <option value="Excellent" <?php echo $item['item_condition'] == 'Excellent' ? 'selected' : ''; ?>>Excellent</option>
                                    <option value="Good" <?php echo $item['item_condition'] == 'Good' ? 'selected' : ''; ?>>Good / Played</option>
                                    <option value="Fair" <?php echo $item['item_condition'] == 'Fair' ? 'selected' : ''; ?>>Fair / Damaged</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Visibility Status *</label>
                                <select name="status" class="form-select" required>
                                    <option value="active" <?php echo $item['status'] == 'active' ? 'selected' : ''; ?>>Active (Visible in Marketplace)</option>
                                    <option value="hidden" <?php echo $item['status'] == 'hidden' ? 'selected' : ''; ?>>Hidden (Archived)</option>
                                    <?php if ($item['status'] == 'sold' || $item['status'] == 'pending'): ?>
                                        <option value="<?php echo $item['status']; ?>" selected disabled><?php echo ucfirst($item['status']); ?> (Immutable)</option>
                                    <?php
endif; ?>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">Technical Specifications *</label>
                                <textarea name="description" id="itemDescription" class="form-control" rows="8" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                            </div>

                            <div class="col-md-12 text-center d-none mb-3" id="officialRefImageContainer">
                                <label class="form-label fw-bold small text-uppercase text-muted d-block mb-3">Official Reference Image</label>
                                <img id="officialRefImage" src="#" class="img-fluid rounded-4 shadow-sm" style="max-height: 200px; border: 3px solid var(--bs-primary-bg-subtle);">
                                <p class="smallest text-primary mt-2">Use this as a guide for your listing photo</p>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">Asset Rendering</label>
                                <div class="preview-pane border rounded-4 p-4 text-center bg-light mb-3">
                                    <img id="imagePreview" src="<?php echo SITE_URL . '/' . htmlspecialchars($item['image_url']); ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 300px;">
                                </div>
                                <label for="imageInput" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                    <i class="bi bi-cloud-arrow-up me-2"></i> Replace Visual
                                </label>
                                <input type="file" name="image" id="imageInput" class="visually-hidden" accept="image/*">
                                <p class="smallest text-muted mt-2">Leave blank to keep current visualization. (Max 5MB)</p>
                            </div>

                            <div class="col-md-12 mt-4 d-grid">
                                <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold rounded-pill shadow-sm">
                                    Commit Modifications <i class="bi bi-shield-check ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const productSelect = document.getElementById('productSelect');
    const itemName = document.getElementById('itemName');
    const itemCategory = document.getElementById('itemCategory');
    const itemDescription = document.getElementById('itemDescription');
    const officialRefImageContainer = document.getElementById('officialRefImageContainer');
    const officialRefImage = document.getElementById('officialRefImage');

    function updateRefPreview() {
        const option = productSelect.options[productSelect.selectedIndex];
        if (option && option.value) {
            const imgUrl = option.getAttribute('data-img');
            if (imgUrl) {
                officialRefImage.src = imgUrl;
                officialRefImageContainer.classList.remove('d-none');
            }
        } else {
            officialRefImageContainer.classList.add('d-none');
        }
    }

    productSelect.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (option && option.value) {
            itemName.value = option.getAttribute('data-name');
            itemCategory.value = option.getAttribute('data-cat');
            itemDescription.value = option.getAttribute('data-desc');
            updateRefPreview();
        } else {
            officialRefImageContainer.classList.add('d-none');
        }
    });

    // Run on load if a product is already selected
    document.addEventListener('DOMContentLoaded', updateRefPreview);

    document.getElementById('imageInput').addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
